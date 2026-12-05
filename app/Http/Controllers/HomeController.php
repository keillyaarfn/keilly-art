<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Artwork;
use App\Models\Category;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $artworks = Artwork::with(['artist', 'category'])->published()->latest()->take(6)->get();

        // withCount + closure: hitung hanya karya yang published
        $categories = Category::withCount(['artworks' => fn ($q) => $q->published()])
            ->orderByDesc('artworks_count')->take(4)->get();

        $artists = Artist::withCount(['artworks' => fn ($q) => $q->published()])
            ->orderByDesc('artworks_count')->take(4)->get();

        return view('home', compact('artworks', 'categories', 'artists'));
    }
}
