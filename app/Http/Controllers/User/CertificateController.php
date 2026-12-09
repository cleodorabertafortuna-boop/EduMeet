<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::with('registration.seminar')
            ->whereHas('registration', fn ($q) => $q->where('user_id', auth()->id()))
            ->latest('issued_at')->paginate(9);

        return view('user.certificates', compact('certificates'));
    }

    /** Dipakai peserta (miliknya sendiri) maupun admin. */
    public function download(Certificate $certificate)
    {
        Gate::authorize('download', $certificate);

        abort_unless(Storage::disk('local')->exists($certificate->certificate_file), 404, 'File sertifikat tidak ditemukan.');

        $ext = pathinfo($certificate->certificate_file, PATHINFO_EXTENSION);
        $name = 'Sertifikat-' . str_replace('/', '-', $certificate->certificate_number) . '.' . $ext;

        return Storage::disk('local')->download($certificate->certificate_file, $name);
    }
}
