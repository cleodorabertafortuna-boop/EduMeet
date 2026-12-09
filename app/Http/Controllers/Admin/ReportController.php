<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $seminars = Seminar::with('category')
            ->withCount([
                'registrations as total_count',
                'registrations as pending_count' => fn ($q) => $q->where('status', 'pending'),
                'registrations as accepted_count' => fn ($q) => $q->where('status', 'accepted'),
                'registrations as rejected_count' => fn ($q) => $q->where('status', 'rejected'),
            ])
            ->when($request->filled('from'), fn ($q) => $q->whereDate('seminar_date', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('seminar_date', '<=', $request->to))
            ->orderByDesc('seminar_date')
            ->get();

        $totals = [
            'total' => $seminars->sum('total_count'),
            'pending' => $seminars->sum('pending_count'),
            'accepted' => $seminars->sum('accepted_count'),
            'rejected' => $seminars->sum('rejected_count'),
        ];

        return view('admin.reports.index', compact('seminars', 'totals'));
    }

    public function export(Request $request)
    {
        $rows = Registration::with('user', 'seminar')
            ->when($request->filled('seminar'), fn ($q) => $q->where('seminar_id', $request->seminar))
            ->orderBy('seminar_id')->orderBy('created_at')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar terbaca benar di Excel
            fputcsv($out, ['Kode', 'Seminar', 'Nama Peserta', 'Email', 'Telepon', 'Status', 'Tanggal Daftar']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->registration_code, $r->seminar->title, $r->user->name, $r->user->email,
                    $r->user->phone, $r->status_label, $r->registration_date->format('d-m-Y H:i'),
                ]);
            }
            fclose($out);
        }, 'laporan-pendaftaran-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
