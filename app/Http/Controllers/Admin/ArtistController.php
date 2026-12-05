<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ArtistController extends Controller
{
    public function index(Request $request): View
    {
        $artists = Artist::withCount('artworks')
            ->when($request->q, fn ($query, $kata) => $query->where('name', 'like', "%{$kata}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.artists.index', compact('artists'));
    }

    public function create(): View
    {
        return view('admin.artists.form', ['artist' => new Artist()]);
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'nationality' => ['nullable', 'string', 'max:100'],
            // 'image' + 'mimes' memeriksa isi file yang sebenarnya, bukan hanya ekstensinya
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('photo')) {
            // Disimpan di storage/app/public/artists; database hanya menyimpan path-nya
            $data['photo'] = $request->file('photo')->store('artists', 'public');
        }

        Artist::create($data);

        return redirect()->route('admin.artists.index')->with('success', 'Artist berhasil ditambahkan.');
    }

    public function edit(Artist $artist): View
    {
        return view('admin.artists.form', compact('artist'));
    }

    public function update(Request $request, Artist $artist): RedirectResponse
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('photo')) {
            // Hapus foto lama agar storage tidak menumpuk
            if ($artist->photo) {
                Storage::disk('public')->delete($artist->photo);
            }
            $data['photo'] = $request->file('photo')->store('artists', 'public');
        } else {
            unset($data['photo']); // tidak upload baru -> pertahankan foto lama
        }

        $artist->update($data);

        return redirect()->route('admin.artists.index')->with('success', 'Artist berhasil diperbarui.');
    }

    public function destroy(Artist $artist): RedirectResponse
    {
        if ($artist->artworks()->exists()) {
            return back()->with('error', 'Artist tidak bisa dihapus karena masih memiliki karya.');
        }

        if ($artist->photo) {
            Storage::disk('public')->delete($artist->photo);
        }
        $artist->delete();

        return redirect()->route('admin.artists.index')->with('success', 'Artist berhasil dihapus.');
    }
}
