<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    /** Status pendaftaran: semua pendaftaran milik peserta */
    public function index()
    {
        $registrations = auth()->user()->registrations()
            ->with('seminar.category', 'certificate')
            ->latest()->paginate(10);

        return view('user.registrations', compact('registrations'));
    }

    /** Riwayat seminar: pendaftaran diterima pada seminar yang sudah lewat/selesai */
    public function history()
    {
        $registrations = auth()->user()->registrations()
            ->with('seminar.category', 'certificate')
            ->where('status', 'accepted')
            ->whereHas('seminar', fn ($q) => $q->whereDate('seminar_date', '<', today())->orWhere('status', 'finished'))
            ->latest()->paginate(10);

        return view('user.history', compact('registrations'));
    }

    /** Form pendaftaran */
    public function create(Seminar $seminar)
    {
        abort_if($seminar->status === 'draft', 404);

        if ($existing = Registration::where('user_id', auth()->id())->where('seminar_id', $seminar->id)->first()) {
            return redirect()->route('user.registrations.show', $existing)
                ->with('info', 'Anda sudah terdaftar pada seminar ini.');
        }

        return view('user.register-form', compact('seminar'));
    }

    public function store(Seminar $seminar)
    {
        request()->validate(['agree' => ['accepted']], ['agree.accepted' => 'Anda harus menyetujui syarat pendaftaran.']);

        $user = auth()->user();

        try {
            $registration = DB::transaction(function () use ($seminar, $user) {
                // Kunci baris seminar agar kuota tidak terlampaui saat banyak pendaftar bersamaan
                $locked = Seminar::whereKey($seminar->id)->lockForUpdate()->first();

                if (!$locked->isRegistrationOpen()) {
                    throw new \DomainException('Pendaftaran seminar ini sudah ditutup.');
                }
                if (Registration::where('user_id', $user->id)->where('seminar_id', $locked->id)->exists()) {
                    throw new \DomainException('Anda sudah terdaftar pada seminar ini.');
                }
                if ($locked->isFull()) {
                    throw new \DomainException('Mohon maaf, kuota seminar sudah penuh.');
                }

                return Registration::create([
                    'user_id' => $user->id,
                    'seminar_id' => $locked->id,
                    'registration_code' => $this->generateCode(),
                    'status' => 'pending',
                    'registration_date' => now(),
                ]);
            });
        } catch (\DomainException $e) {
            return redirect()->route('seminars.show', $seminar)->with('error', $e->getMessage());
        } catch (QueryException $e) {
            // Jaring pengaman: unique(user_id, seminar_id) di database
            return redirect()->route('seminars.show', $seminar)->with('error', 'Anda sudah terdaftar pada seminar ini.');
        }

        return redirect()->route('user.registrations.show', $registration)
            ->with('success', 'Pendaftaran berhasil! Mohon tunggu verifikasi dari penyelenggara.');
    }

    public function show(Registration $registration)
    {
        Gate::authorize('view', $registration);

        $registration->load('seminar.category', 'certificate');

        return view('user.registration-detail', compact('registration'));
    }

    private function generateCode(): string
    {
        do {
            $code = 'EDM-' . strtoupper(Str::random(8));
        } while (Registration::where('registration_code', $code)->exists());

        return $code;
    }
}
