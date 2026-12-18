<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Discount;
use App\Models\PaymentMethod;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Data demo apotek untuk lingkungan lokal.
 */
class DemoMasterDataSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Demo master data dilewati di production.');

            return;
        }

        $categories = [
            ['name' => 'Obat Bebas', 'slug' => 'obat-bebas', 'sort_order' => 1],
            ['name' => 'Obat Bebas Terbatas', 'slug' => 'obat-bebas-terbatas', 'sort_order' => 2],
            ['name' => 'Alat Kesehatan', 'slug' => 'alat-kesehatan', 'sort_order' => 3],
            ['name' => 'Suplement', 'slug' => 'suplement', 'sort_order' => 4],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category + ['is_active' => true]);
        }

        $products = [
            ['Paracetamol 500 mg', 'PARA500', 3000, 5000, 'obat-bebas'],
            ['Amoxicillin 500 mg', 'AMOX500', 8000, 12000, 'obat-bebas-terbatas'],
            ['Salbutamol Sirup', 'SALSIR', 18000, 25000, 'obat-bebas-terbatas'],
            ['Termometer Digital', 'TERM01', 25000, 35000, 'alat-kesehatan'],
            ['Masker Medis 3 Ply', 'MASK3P', 20000, 28000, 'alat-kesehatan'],
            ['Vitamin C 1000 mg', 'VITC1000', 12000, 18000, 'suplement'],
        ];

        foreach ($products as [$name, $sku, $cost, $price, $categorySlug]) {
            $category = Category::where('slug', $categorySlug)->firstOrFail();

            Product::updateOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $category->id,
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'cost_price' => $cost,
                    'sale_price' => $price,
                    'stock_type' => 'limited',
                    'stock' => 100,
                    'is_active' => true,
                    'is_available' => true,
                    'is_kitchen' => false,
                ]
            );
        }

        PaymentMethod::firstOrCreate(['code' => 'cash'], ['name' => 'Tunai', 'type' => 'cash', 'is_active' => true, 'sort_order' => 1]);
        PaymentMethod::updateOrCreate(['code' => 'qris'], ['name' => 'QRIS', 'type' => 'online', 'is_active' => true, 'sort_order' => 2, 'config' => ['provider' => 'qris']]);
        PaymentMethod::firstOrCreate(['code' => 'debit_card'], ['name' => 'Kartu Debit', 'type' => 'online', 'is_active' => true, 'sort_order' => 3, 'config' => ['provider' => 'mock']]);

        Discount::firstOrCreate(
            ['code' => 'DISKON10'],
            [
                'name' => 'Diskon 10%',
                'type' => 'percentage',
                'value' => 10,
                'min_amount' => 50000,
                'is_automatic' => false,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addYear(),
                'is_active' => true,
            ]
        );
    }
}
