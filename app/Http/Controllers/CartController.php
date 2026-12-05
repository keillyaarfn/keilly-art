<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\CartItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    // GET /cart
    public function index(Request $request): View
    {
        // firstOrCreate: ambil cart milik user, atau buat jika belum ada
        $cart = $request->user()->cart()->firstOrCreate();
        $items = $cart->items()->with('artwork.artist')->get();

        $total = $items->sum(fn ($item) => $item->artwork->price * $item->quantity);
        $hasPhysical = $items->contains(fn ($item) => $item->artwork->isPhysical());

        return view('cart.index', compact('items', 'total', 'hasPhysical'));
    }

    // POST /cart/{artwork}
    public function store(Request $request, Artwork $artwork): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);
        $quantity = $data['quantity'] ?? 1;

        // Aturan: hanya karya published dengan stok > 0 yang bisa dibeli
        if (! $artwork->isAvailable()) {
            return back()->with('error', 'Karya ini tidak tersedia untuk dibeli.');
        }

        $cart = $request->user()->cart()->firstOrCreate();
        $item = $cart->items()->where('artwork_id', $artwork->id)->first();
        $alreadyInCart = $item?->quantity ?? 0;

        // Jumlah di keranjang + jumlah baru tidak boleh melebihi stok
        if ($alreadyInCart + $quantity > $artwork->stock) {
            return back()->with('error',
                "Stok {$artwork->title} tersisa {$artwork->stock}; di keranjangmu sudah ada {$alreadyInCart}.");
        }

        if ($item) {
            $item->update(['quantity' => $alreadyInCart + $quantity]);
        } else {
            $cart->items()->create(['artwork_id' => $artwork->id, 'quantity' => $quantity]);
        }

        return back()->with('success', "{$artwork->title} ditambahkan ke keranjang.");
    }

    // PATCH /cart/items/{item}
    public function update(Request $request, CartItem $item): RedirectResponse
    {
        $this->authorizeItem($request, $item);

        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1']]);
        $artwork = $item->artwork;

        if (! $artwork->isAvailable()) {
            return back()->with('error', 'Karya ini sudah tidak tersedia.');
        }
        if ($data['quantity'] > $artwork->stock) {
            return back()->with('error', "Stok {$artwork->title} hanya tersisa {$artwork->stock}.");
        }

        $item->update(['quantity' => $data['quantity']]);

        return back()->with('success', 'Jumlah diperbarui.');
    }

    // DELETE /cart/items/{item}
    public function destroy(Request $request, CartItem $item): RedirectResponse
    {
        $this->authorizeItem($request, $item);
        $item->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    // Customer tidak boleh mengubah item milik customer lain (mencegah akses via ID)
    private function authorizeItem(Request $request, CartItem $item): void
    {
        abort_unless($item->cart->user_id === $request->user()->id, 403);
    }
}
