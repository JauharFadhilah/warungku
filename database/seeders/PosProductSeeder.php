<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PosProductSeeder extends Seeder
{
    /**
     * Seed akun kasir POS, kategori, produk retail, dan skema harga grosir.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'kasir@warungku.id'],
            [
                'staff_code' => 'KSR-001',
                'name' => 'Siti Kasir',
                'phone' => '085678901122',
                'whatsapp' => '+62 856-7890-1122',
                'password' => Hash::make('123456'),
                'role' => 'kasir',
                'branch_id' => 1,
                'branch' => 'Cabang Utama - Pasar Baru',
                'status' => 'aktif',
                'joined_at' => 'Agu 2024',
                'avatar_theme' => 'amber',
            ]
        );

        $categories = [
            'sembako' => Category::firstOrCreate(
                ['slug' => 'sembako'],
                ['name' => 'Sembako', 'description' => 'Bahan kebutuhan pokok sehari-hari']
            ),
            'minuman-dingin' => Category::firstOrCreate(
                ['slug' => 'minuman-dingin'],
                ['name' => 'Minuman Dingin', 'description' => 'Aneka minuman kemasan dan dingin']
            ),
            'snack-biskuit' => Category::firstOrCreate(
                ['slug' => 'snack-biskuit'],
                ['name' => 'Snack & Biskuit', 'description' => 'Makanan ringan, mie instan, dan biskuit']
            ),
            'bumbu-dapur' => Category::firstOrCreate(
                ['slug' => 'bumbu-dapur'],
                ['name' => 'Bumbu Dapur', 'description' => 'Gula, garam, kecap, dan bumbu masak']
            ),
        ];

        $productsData = [
            [
                'category' => 'sembako',
                'sku' => 'BRG-001',
                'barcode' => '8991001100011',
                'name' => 'Minyak Goreng Bimoli 2L',
                'unit' => 'pcs',
                'stock_qty' => 38,
                'buy_price' => 32000,
                'sell_price_retail' => 38500,
                'image' => '/images/products/bimoli-2l.svg',
                'wholesales' => [
                    ['min_qty' => 5, 'wholesale_price' => 35000],
                ],
            ],
            [
                'category' => 'sembako',
                'sku' => 'BRG-002',
                'barcode' => '8991001100028',
                'name' => 'Beras Ramos Super 5kg',
                'unit' => 'kg',
                'stock_qty' => 24,
                'buy_price' => 65000,
                'sell_price_retail' => 74000,
                'image' => '/images/products/beras-5kg.svg',
                'wholesales' => [
                    ['min_qty' => 2, 'wholesale_price' => 71500],
                ],
            ],
            [
                'category' => 'snack-biskuit',
                'sku' => 'BRG-003',
                'barcode' => '8991001100035',
                'name' => 'Indomie Mi Goreng 85g',
                'unit' => 'pcs',
                'stock_qty' => 140,
                'buy_price' => 2600,
                'sell_price_retail' => 3100,
                'image' => '/images/products/indomie-goreng.svg',
                'wholesales' => [
                    ['min_qty' => 10, 'wholesale_price' => 2900],
                    ['min_qty' => 40, 'wholesale_price' => 2750],
                ],
            ],
            [
                'category' => 'minuman-dingin',
                'sku' => 'BRG-004',
                'barcode' => '8991001100042',
                'name' => 'Teh Pucuk Harum 350ml',
                'unit' => 'pcs',
                'stock_qty' => 52,
                'buy_price' => 3100,
                'sell_price_retail' => 4000,
                'image' => '/images/products/teh-pucuk.svg',
                'wholesales' => [
                    ['min_qty' => 12, 'wholesale_price' => 3600],
                ],
            ],
            [
                'category' => 'bumbu-dapur',
                'sku' => 'BRG-005',
                'barcode' => '8991001100059',
                'name' => 'Gulaku Tebu Premium 1kg',
                'unit' => 'pcs',
                'stock_qty' => 45,
                'buy_price' => 14800,
                'sell_price_retail' => 17500,
                'image' => '/images/products/gulaku-1kg.svg',
                'wholesales' => [
                    ['min_qty' => 6, 'wholesale_price' => 16500],
                ],
            ],
            [
                'category' => 'minuman-dingin',
                'sku' => 'BRG-006',
                'barcode' => '8991001100066',
                'name' => 'Kopi Kapal Api Spesial 165g',
                'unit' => 'pcs',
                'stock_qty' => 63,
                'buy_price' => 12800,
                'sell_price_retail' => 15000,
                'image' => '/images/products/kapal-api.svg',
                'wholesales' => [
                    ['min_qty' => 10, 'wholesale_price' => 14100],
                ],
            ],
            [
                'category' => 'bumbu-dapur',
                'sku' => 'BRG-007',
                'barcode' => '8991001100073',
                'name' => 'Kecap Manis Bango 520ml',
                'unit' => 'pcs',
                'stock_qty' => 30,
                'buy_price' => 19500,
                'sell_price_retail' => 23500,
                'image' => '/images/products/bango-520ml.svg',
                'wholesales' => [
                    ['min_qty' => 6, 'wholesale_price' => 21800],
                ],
            ],
            [
                'category' => 'minuman-dingin',
                'sku' => 'BRG-008',
                'barcode' => '8991001100080',
                'name' => 'Air Mineral Aqua 600ml',
                'unit' => 'pcs',
                'stock_qty' => 96,
                'buy_price' => 2400,
                'sell_price_retail' => 3500,
                'image' => '/images/products/aqua-600ml.svg',
                'wholesales' => [
                    ['min_qty' => 24, 'wholesale_price' => 2800],
                ],
            ],
            [
                'category' => 'snack-biskuit',
                'sku' => 'BRG-009',
                'barcode' => '8991001100097',
                'name' => 'Roma Kelapa Biskuit 300g',
                'unit' => 'pcs',
                'stock_qty' => 40,
                'buy_price' => 9200,
                'sell_price_retail' => 11500,
                'image' => '/images/products/roma-kelapa.svg',
                'wholesales' => [
                    ['min_qty' => 6, 'wholesale_price' => 10500],
                ],
            ],
        ];

        foreach ($productsData as $item) {
            $category = $categories[$item['category']];
            $wholesales = $item['wholesales'];
            unset($item['category'], $item['wholesales']);

            $product = Product::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    ...$item,
                    'category_id' => $category->id,
                    'status' => 'aktif',
                ]
            );

            $product->wholesales()->delete();
            $product->wholesales()->createMany($wholesales);
        }
    }
}
