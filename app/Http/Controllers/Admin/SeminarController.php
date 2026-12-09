<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SeminarRequest;
use App\Models\Category;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SeminarController extends Controller
{
    public function index(Request $request)
    {
        $seminars = Seminar::with('category')
            ->withCount(['registrations as used_count' => fn ($q) => $q->whereIn('status', ['pending', 'accepted'])])
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . $request->q . '%'))
            ->latest('seminar_date')
            ->paginate(10)->withQueryString();

        return view('admin.seminars.index', compact('seminars'));
    }

    public function create()
    {
        return view('admin.seminars.create', [
            'seminar' => new Seminar(['status' => 'open', 'quota' => 50]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(SeminarRequest $request)
    {
        $data = $request->validated();
        $data['admin_id'] = $request->user()->id;
        $data['slug'] = $this->uniqueSlug($data['title']);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        Seminar::create($data);

        return redirect()->route('admin.seminars.index')->with('success', 'Seminar berhasil ditambahkan.');
    }

    public function edit(Seminar $seminar)
    {
        return view('admin.seminars.edit', [
            'seminar' => $seminar,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(SeminarRequest $request, Seminar $seminar)
    {
        $data = $request->validated();

        // Kuota tidak boleh lebih kecil dari jumlah pendaftar aktif
        if ($data['quota'] < $seminar->used_quota) {
            return back()->withInput()->withErrors([
                'quota' => 'Kuota tidak boleh kurang dari jumlah pendaftar aktif (' . $seminar->used_quota . ').',
            ]);
        }

        if ($seminar->title !== $data['title']) {
            $data['slug'] = $this->uniqueSlug($data['title'], $seminar->id);
        }

        if ($request->hasFile('poster')) {
            if ($seminar->poster) {
                Storage::disk('public')->delete($seminar->poster);
            }
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $seminar->update($data);

        return redirect()->route('admin.seminars.index')->with('success', 'Seminar berhasil diperbarui.');
    }

    public function destroy(Seminar $seminar)
    {
        if ($seminar->poster) {
            Storage::disk('public')->delete($seminar->poster);
        }

        // Hapus file sertifikat milik pendaftar seminar ini
        foreach ($seminar->registrations()->with('certificate')->get() as $reg) {
            if ($reg->certificate) {
                Storage::disk('local')->delete($reg->certificate->certificate_file);
            }
        }

        $seminar->delete();

        return redirect()->route('admin.seminars.index')->with('success', 'Seminar berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 2;

        while (Seminar::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
