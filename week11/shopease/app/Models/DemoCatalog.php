<?php

namespace App\Models;

class DemoCatalog
{
    public function categories(): array
    {
        return [
            'elektronik' => ['name' => 'Elektronik', 'icon' => 'headphones'],
            'fashion' => ['name' => 'Fashion', 'icon' => 'bag'],
            'aksesoris' => ['name' => 'Aksesoris', 'icon' => 'watch'],
            'kesehatan-kecantikan' => ['name' => 'Kesehatan & Kecantikan', 'icon' => 'heart-pulse'],
            'rumah-gaya-hidup' => ['name' => 'Rumah & Gaya Hidup', 'icon' => 'house-door'],
            'olahraga' => ['name' => 'Olahraga', 'icon' => 'bicycle'],
        ];
    }

    public function activeProducts(): array
    {
        // Urutan data demo: produk terbaru lebih dulu.
        $rows = [
            [1, 'Wireless Headphone', 'elektronik', 299000, 20, 'headphone', 'Headphone nirkabel dengan bantalan telinga lembut dan ikat kepala yang dapat disesuaikan. Cocok untuk menemani perjalanan atau bekerja di meja.', true],
            [2, 'Sneakers Casual', 'fashion', 350000, 15, 'sneakers', 'Sneakers bertali dengan warna netral dan sol bertekstur untuk padanan kasual sehari-hari.', true],
            [3, 'Smart Watch', 'elektronik', 450000, 10, 'smartwatch', 'Jam pintar dengan layar sentuh untuk melihat waktu dan ringkasan aktivitas langsung dari pergelangan tangan.', true],
            [4, 'Ransel Kanvas', 'aksesoris', 245000, 12, 'backpack', 'Ransel kanvas dengan saku depan untuk perlengkapan kecil dan ruang utama untuk buku atau barang harian.', true],
            [5, 'Pelembap Wajah', 'kesehatan-kecantikan', 159000, 8, 'skincare', 'Pelembap untuk rutinitas perawatan kulit harian. Gunakan sesuai petunjuk pemakaian pada kemasan.', true],
            [6, 'Lampu Meja Studio', 'rumah-gaya-hidup', 189000, 7, 'lamp', 'Lampu meja dengan arah cahaya yang cocok untuk sudut baca atau meja belajar.', true],
            [7, 'Botol Minum Sport', 'olahraga', 89000, 24, 'bottle', 'Botol minum pakai ulang untuk latihan, perjalanan singkat, dan aktivitas di luar rumah.', true],
            [8, 'Keyboard Mekanik', 'elektronik', 429000, 6, 'keyboard', 'Keyboard dengan tombol mekanik untuk aktivitas mengetik dan bermain di meja kerja.', true],
            [9, 'Kaos Katun Basic', 'fashion', 99000, 18, 'shirt', 'Kaos katun berpotongan reguler yang mudah dipadukan dengan celana favorit.', true],
            [10, 'Kacamata Hitam', 'aksesoris', 129000, 0, 'sunglasses', 'Kacamata berlensa gelap dengan desain kasual untuk melengkapi penampilan di luar ruangan.', true],
            [11, 'Mug Keramik', 'rumah-gaya-hidup', 69000, 14, 'mug', 'Mug keramik dengan pegangan nyaman untuk kopi pagi atau teh sore.', true],
            [12, 'Matras Latihan', 'olahraga', 149000, 9, 'yoga', 'Matras olahraga untuk peregangan, yoga, atau latihan ringan di rumah.', true],
            [13, 'Ransel Arsip', 'aksesoris', 220000, 0, 'backpack', 'Contoh produk nonaktif untuk pengujian katalog.', false],
        ];

        $categories = $this->categories();
        $products = [];
        foreach ($rows as [$id, $name, $category, $price, $stock, $image, $description, $active]) {
            if (! $active) {
                continue;
            }

            $products[$id] = [
                'id' => $id,
                'name' => $name,
                'category' => $category,
                'categoryName' => $categories[$category]['name'],
                'price' => $price,
                'stock' => $stock,
                'image' => $image . '.jpg',
                'description' => $description,
            ];
        }

        return $products;
    }

    public function bestSellers(array $products): array
    {
        $selection = [];
        foreach ([3, 2, 6, 7] as $id) {
            if (isset($products[$id])) {
                $selection[] = $products[$id];
            }
        }

        return $selection;
    }
}
