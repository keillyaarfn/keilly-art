<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\Artwork;
use App\Models\Category;
use App\Models\Message;
use App\Models\Order;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'artworks' => Artwork::count(),
            'artists' => Artist::count(),
            'categories' => Category::count(),
            'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'orders' => Order::count(),
            // Penjualan dihitung hanya dari pesanan yang pembayarannya sudah diverifikasi admin
            'sales' => Order::whereHas('payments', fn ($q) => $q->where('payment_status', 'verified'))->sum('total'),
        ];

        $latestOrders = Order::latest()->take(5)->get();
        $latestMessages = Message::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestOrders', 'latestMessages'));
    }
}
