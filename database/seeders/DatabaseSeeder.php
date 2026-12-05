<?php

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\Artwork;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== 1. AKUN DEMO =====
        User::create([
            'name' => 'Admin Artspace',
            'email' => 'admin@artspace.test',
            'password' => Hash::make('admin12345'),
            'role' => User::ROLE_ADMIN,
        ]);

        User::create([
            'name' => 'Customer Demo',
            'email' => 'customer@artspace.test',
            'password' => Hash::make('customer12345'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        // ===== 2. KATEGORI =====
        $kategori = [];
        foreach ([
            ['Abstract', 'Karya abstrak dengan warna dan bentuk ekspresif.'],
            ['Surrealism', 'Karya bernuansa mimpi dan imajinasi.'],
            ['Landscape', 'Pemandangan alam dan suasana ruang terbuka.'],
            ['Digital Art', 'Karya ilustrasi digital dalam format file.'],
        ] as [$nama, $desk]) {
            $kategori[$nama] = Category::create([
                'name' => $nama,
                'slug' => Str::slug($nama),
                'description' => $desk,
            ]);
        }

        // ===== 3. ARTIST (nama fiktif, boleh diganti lewat dashboard admin) =====
        $naya = Artist::create([
            'name' => 'Naya Arsana', 'nationality' => 'Indonesia',
            'bio' => 'Pelukis abstrak yang gemar bermain dengan tekstur dan warna hangat.',
        ]);
        $raka = Artist::create([
            'name' => 'Raka Wirawan', 'nationality' => 'Indonesia',
            'bio' => 'Pelukis lanskap yang terinspirasi suasana alam tropis yang tenang.',
        ]);
        $lena = Artist::create([
            'name' => 'Lena Moretti', 'nationality' => 'Italia',
            'bio' => 'Seniman surealis dengan komposisi simbolik bernuansa emas dan krem.',
        ]);
        $haru = Artist::create([
            'name' => 'Haru Mizuno', 'nationality' => 'Jepang',
            'bio' => 'Ilustrator digital yang menggabungkan gaya minimalis dan warna neon lembut.',
        ]);

        // ===== 4. ARTWORK (4 karya fisik dari UI lama + 2 digital + 1 draft) =====
        $karya = [
            ['Surealism Art', $lena, 'Surrealism', 'physical', 'artworks/surealisme.jpg',
             'Lukisan abstrak dengan perpaduan warna hitam, krem, dan emas.',
             'Akrilik di atas kanvas', 2025, 850000, 1, 'published'],
            ['Silent Nature', $raka, 'Landscape', 'physical', 'artworks/silent-nature.jpg',
             'Lukisan pemandangan dengan nuansa warna natural yang menenangkan.',
             'Cat minyak di atas kanvas', 2024, 650000, 2, 'published'],
            ['Abstract Soul', $naya, 'Abstract', 'physical', 'artworks/abstract-soul.jpg',
             'Lukisan abstrak modern dengan karakter artistik yang kuat.',
             'Akrilik di atas kanvas', 2025, 1200000, 1, 'published'],
            ['Golden Horizon', $naya, 'Abstract', 'physical', 'artworks/golden-horizon.jpg',
             'Lukisan abstrak dengan gradasi emas yang menyerupai cakrawala senja.',
             'Cetak giclee, edisi terbatas', 2026, 950000, 3, 'published'],
            ['Neon Tide', $haru, 'Digital Art', 'digital', null,
             'Ilustrasi digital gelombang neon. File dikirim manual oleh admin setelah pembayaran diverifikasi.',
             'Ilustrasi digital, PNG 4000x5000 px', 2026, 250000, 100, 'published'],
            ['Paper Moon', $haru, 'Digital Art', 'digital', null,
             'Ilustrasi digital minimalis bertema bulan dan kertas lipat.',
             'Ilustrasi digital, PNG 3000x4000 px', 2026, 180000, 100, 'published'],
            ['Unfinished Study', $raka, 'Landscape', 'physical', null,
             'Karya yang masih berstatus draft (tidak tampil di katalog dan tidak bisa dibeli).',
             'Cat air di atas kertas', 2026, 500000, 1, 'draft'],
        ];

        foreach ($karya as [$judul, $artist, $kat, $tipe, $gambar, $desk, $medium, $tahun, $harga, $stok, $status]) {
            Artwork::create([
                'artist_id' => $artist->id,
                'category_id' => $kategori[$kat]->id,
                'title' => $judul,
                'slug' => Str::slug($judul),
                'description' => $desk,
                'image' => $gambar,
                'product_type' => $tipe,
                'medium' => $medium,
                'year' => $tahun,
                'price' => $harga,
                'stock' => $stok,
                'status' => $status,
            ]);
        }
    }
}
