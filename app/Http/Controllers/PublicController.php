<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\User;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $upcoming = Seminar::with('category')
            ->where('status', 'open')
            ->whereDate('seminar_date', '>=', today())
            ->orderBy('seminar_date')
            ->take(6)->get();

        $stats = [
            'seminars' => Seminar::where('status', '!=', 'draft')->count(),
            'participants' => User::where('role', 'user')->count(),
            'categories' => Category::count(),
        ];

        return view('home', compact('upcoming', 'stats'));
    }

    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $seminars = Seminar::with('category')
            ->where('status', '!=', 'draft')
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . $request->q . '%'))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->orderByRaw("FIELD(status, 'open', 'closed', 'finished')")
            ->orderBy('seminar_date')
            ->paginate(9)->withQueryString();

        return view('seminars.index', compact('seminars', 'categories'));
    }

    public function show(Seminar $seminar)
    {
        abort_if($seminar->status === 'draft', 404);

        $seminar->load('category', 'admin');

        $registration = auth()->check()
            ? Registration::where('user_id', auth()->id())->where('seminar_id', $seminar->id)->first()
            : null;

        return view('seminars.show', compact('seminar', 'registration'));
    }

    public function about()
    {
        return view('about');
    }
}
