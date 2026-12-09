<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $registrations = Registration::with('user', 'seminar')
            ->when($request->filled('seminar'), fn ($q) => $q->where('seminar_id', $request->seminar))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->whereHas('user', fn ($u) => $u->where('name', 'like', '%' . $request->q . '%')
                    ->orWhere('email', 'like', '%' . $request->q . '%'));
            })
            ->latest()
            ->paginate(12)->withQueryString();

        $seminars = Seminar::orderBy('title')->get(['id', 'title']);

        return view('admin.registrations.index', compact('registrations', 'seminars'));
    }

    public function update(Request $request, Registration $registration)
    {
        Gate::authorize('verify', $registration);

        $data = $request->validate(['status' => ['required', 'in:pending,accepted,rejected']]);

        $registration->update($data);

        return back()->with('success', 'Status pendaftaran ' . $registration->user->name . ' diubah menjadi "' . $registration->status_label . '".');
    }
}
