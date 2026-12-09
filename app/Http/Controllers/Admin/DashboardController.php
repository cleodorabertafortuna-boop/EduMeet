<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'seminars' => Seminar::count(),
            'open' => Seminar::where('status', 'open')->count(),
            'participants' => User::where('role', 'user')->count(),
            'registrations' => Registration::count(),
            'pending' => Registration::where('status', 'pending')->count(),
            'accepted' => Registration::where('status', 'accepted')->count(),
            'rejected' => Registration::where('status', 'rejected')->count(),
            'certificates' => Certificate::count(),
        ];

        $latest = Registration::with('user', 'seminar')->latest()->take(6)->get();

        $popular = Seminar::withCount(['registrations as total_registrations' => fn ($q) => $q->whereIn('status', ['pending', 'accepted'])])
            ->orderByDesc('total_registrations')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latest', 'popular'));
    }
}
