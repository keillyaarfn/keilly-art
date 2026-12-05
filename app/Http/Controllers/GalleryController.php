<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    // GET /gallery?q=&category=&type=&sort=
    public function index(Request $request): View
    {
        $query = Artwork::with(['artist', 'category'])->published()->search($request->q);

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if (in_array($request->type, ['physical', 'digital'], true)) {
            $query->where('product_type', $request->type);
        }

        // Sorting memakai daftar yang diizinkan (whitelist), bukan langsung dari input user
        match ($request->sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'title' => $query->orderBy('title'),
            default => $query->latest(),
        };

        $artworks = $query->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('gallery.index', compact('artworks', 'categories'));
    }

    // GET /artworks/{artwork}  (memakai slug)
    public function show(Artwork $artwork): View
    {
        // Karya draft hanya boleh dilihat admin; pengunjung dan customer mendapat 404
        abort_unless($artwork->status === Artwork::STATUS_PUBLISHED || auth()->user()?->isAdmin(), 404);

        $artwork->load(['artist', 'category']);

        $related = Artwork::with(['artist', 'category'])->published()
            ->where('artist_id', $artwork->artist_id)
            ->where('id', '!=', $artwork->id)
            ->take(3)->get();

        return view('gallery.show', compact('artwork', 'related'));
    }
}
