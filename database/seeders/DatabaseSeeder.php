<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * The single product sold on the landing page (Dermafis — a Hedaaya brand).
 * Safe to re-run: an existing product is left untouched.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['slug' => 'combo'], ['name' => 'Combo', 'is_active' => true]);

        $product = Product::firstOrCreate(['slug' => 'scalp-care-combo'], [
            'category_id' => $category->id,
            'name' => 'Scalp Care Combo',
            'sku' => 'HSCC',
            'short_description' => 'ফাঙ্গাল নিয়ে ভয় আর নয়। বিজ্ঞানে বুঝুন, প্রকৃতিতে যত্ন নিন।',
            'regular_price' => 3530,
            'sale_price' => 1150,
            'track_stock' => false,
            'stock' => 0,
            'max_quantity' => 10,
            'main_image' => 'images/hh/combo.webp',
            'bizmation_title' => 'Scalp Care Combo -[HSCC]',
            'meta_title' => 'Dermafis — ফাঙ্গাল নিয়ে ভয় আর নয়।',
            'meta_description' => '১০ মিনিটেই স্ক্যাল্পের যন্ত্রণা থেকে মুক্তি। প্রাকৃতিক উপাদানে তৈরি, ল্যাবে পরীক্ষিত Dermafis স্ক্যাল্প কেয়ার কম্বো। ক্যাশ অন ডেলিভারি।',
            'is_active' => true,
        ]);

        if (! $product->packages()->exists()) {
            $product->packages()->create([
                'name' => 'Scalp Care Combo', 'units' => 1, 'price' => 1150, 'regular_price' => 3530,
                'is_default' => true, 'is_active' => true, 'sort_order' => 0,
            ]);
        }
    }
}
