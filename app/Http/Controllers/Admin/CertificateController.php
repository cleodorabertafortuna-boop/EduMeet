<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $registrations = Registration::with('user', 'seminar', 'certificate')
            ->where('status', 'accepted')
            ->when($request->filled('seminar'), fn ($q) => $q->where('seminar_id', $request->seminar))
            ->latest()
            ->paginate(10)->withQueryString();

        $seminars = Seminar::orderBy('title')->get(['id', 'title']);

        return view('admin.certificates.index', compact('registrations', 'seminars'));
    }

    public function store(Request $request, Registration $registration)
    {
        Gate::authorize('manage', Certificate::class);

        abort_unless($registration->status === 'accepted', 422, 'Sertifikat hanya untuk peserta yang diterima.');

        $request->validate([
            'certificate_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'certificate_number' => ['nullable', 'string', 'max:60'],
        ], [], ['certificate_file' => 'file sertifikat', 'certificate_number' => 'nomor sertifikat']);

        $existing = $registration->certificate;

        $number = $request->certificate_number
            ?: ($existing->certificate_number ?? 'CERT/' . now()->format('Y') . '/' . str_pad($registration->id, 5, '0', STR_PAD_LEFT) . '/' . strtoupper(Str::random(4)));

        // Pastikan nomor unik (kecuali milik sertifikat ini sendiri)
        $duplicate = Certificate::where('certificate_number', $number)
            ->when($existing, fn ($q) => $q->where('id', '!=', $existing->id))->exists();
        if ($duplicate) {
            return back()->withErrors(['certificate_number' => 'Nomor sertifikat sudah dipakai.']);
        }

        // Disimpan di disk privat (storage/app) — hanya bisa diunduh lewat controller
        $path = $request->file('certificate_file')->store('certificates', 'local');

        if ($existing) {
            Storage::disk('local')->delete($existing->certificate_file);
            $existing->update(['certificate_number' => $number, 'certificate_file' => $path, 'issued_at' => now()]);
        } else {
            Certificate::create([
                'registration_id' => $registration->id,
                'certificate_number' => $number,
                'certificate_file' => $path,
                'issued_at' => now(),
            ]);
        }

        return back()->with('success', 'Sertifikat untuk ' . $registration->user->name . ' berhasil diunggah.');
    }

    public function destroy(Certificate $certificate)
    {
        Gate::authorize('manage', Certificate::class);

        Storage::disk('local')->delete($certificate->certificate_file);
        $certificate->delete();

        return back()->with('success', 'Sertifikat berhasil dihapus.');
    }
}
