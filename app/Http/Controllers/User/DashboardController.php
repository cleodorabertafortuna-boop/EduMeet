<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Seminar;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total' => $user->registrations()->count(),
            'pending' => $user->registrations()->where('status', 'pending')->count(),
            'accepted' => $user->registrations()->where('status', 'accepted')->count(),
            'certificates' => Certificate::whereHas('registration', fn ($q) => $q->where('user_id', $user->id))->count(),
        ];

        $myRegistrations = $user->registrations()->with('seminar.category', 'certificate')->latest()->take(4)->get();

        $recommended = Seminar::with('category')
            ->where('status', 'open')
            ->whereDate('registration_deadline', '>=', today())
            ->whereNotIn('id', $user->registrations()->pluck('seminar_id'))
            ->orderBy('seminar_date')->take(3)->get();

        return view('user.dashboard', compact('stats', 'myRegistrations', 'recommended'));
    }
}
