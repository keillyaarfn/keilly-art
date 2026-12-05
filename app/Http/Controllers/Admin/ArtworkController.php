<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\Artwork;
use App\Models\Category;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ArtworkController extends Controller
{
    // READ + SEARCH + FILTER: GET /admin/artworks?q=judul&status=draft
    public function index(Request $request): View
    {
        $artworks = Artwork::with(['artist', 'category'])
            ->search($request->q)                                   // scope di model Artwork
            ->when($request->status, fn ($query, $s) => $query->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.artworks.index', compact('artworks'));
    }

    public function create(): View
    {
        return view('admin.artworks.form', [
            'artwork' => new Artwork(['product_type' => 'physical', 'status' => 'draft', 'stock' => 1]),
            'artists' => Artist::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'artist_id' => ['required', 'exists:artists,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'product_type' => ['required', 'in:physical,digital'],
            'medium' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1000', 'max:' . date('Y')],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:draft,published'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    // CREATE: POST /admin/artworks
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['slug'] = Slug::unique(Artwork::class, $data['title']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('artworks', 'public');
        }

        Artwork::create($data);

        return redirect()->route('admin.artworks.index')->with('success', 'Artwork berhasil ditambahkan.');
    }

    public function edit(Artwork $artwork): View
    {
        return view('admin.artworks.form', [
            'artwork' => $artwork,
            'artists' => Artist::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    // UPDATE: PUT /admin/artworks/{artwork}
    public function update(Request $request, Artwork $artwork): RedirectResponse
    {
        $data = $request->validate($this->rules());

        // Slug hanya dibuat ulang jika judul berubah (agar URL lama tidak rusak tanpa alasan)
        if ($data['title'] !== $artwork->title) {
            $data['slug'] = Slug::unique(Artwork::class, $data['title'], $artwork->id);
        }

        if ($request->hasFile('image')) {
            if ($artwork->image) {
                Storage::disk('public')->delete($artwork->image);
            }
            $data['image'] = $request->file('image')->store('artworks', 'public');
        } else {
            unset($data['image']);
        }

        $artwork->update($data);

        return redirect()->route('admin.artworks.index')->with('success', 'Artwork berhasil diperbarui.');
    }

    // DELETE: DELETE /admin/artworks/{artwork}
    public function destroy(Artwork $artwork): RedirectResponse
    {
        if ($artwork->image) {
            Storage::disk('public')->delete($artwork->image);
        }

        // order_items.artwork_id otomatis menjadi NULL (nullOnDelete), riwayat order tetap aman
        $artwork->delete();

        return redirect()->route('admin.artworks.index')->with('success', 'Artwork berhasil dihapus.');
    }
}
