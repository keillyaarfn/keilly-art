<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use Illuminate\View\View;

class ArtistProfileController extends Controller
{
    public function index(): View
    {
        $artists = Artist::withCount(['artworks' => fn ($q) => $q->published()])
            ->orderBy('name')->paginate(12);

        return view('artists.index', compact('artists'));
    }

    public function show(Artist $artist): View
    {
        $artworks = $artist->artworks()->with(['artist', 'category'])->published()->latest()->get();

        return view('artists.show', compact('artist', 'artworks'));
    }
}
