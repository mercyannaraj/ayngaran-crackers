<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function enquiry()
    {
        return view('contact');
    }

    public function safetyTips()
    {
        return view('safety-tips');
    }

    public function quickEnquiry()
    {
        $allProducts = \App\Models\Product::where('is_active', true)->get();
        
        // If DB is empty, provide some dummy data for demonstration based on the reference image
        if ($allProducts->isEmpty()) {
            $dummyData = [
                (object)[
                    'id' => 1, 'code' => '200', 'name' => 'Rs.2000 Package', 'category' => 'FAMILY COMBO PACKS',
                    'per' => '1 Bag', 'price' => 2000, 'old_price' => 2000, 'image' => null, 'emoji' => '🎇'
                ],
                (object)[
                    'id' => 2, 'code' => '201', 'name' => 'Rs.3000 Package', 'category' => 'FAMILY COMBO PACKS',
                    'per' => '1 Box', 'price' => 3000, 'old_price' => 3000, 'image' => null, 'emoji' => '🎇'
                ],
                (object)[
                    'id' => 3, 'code' => '202', 'name' => 'Rs.5000 Package', 'category' => 'FAMILY COMBO PACKS',
                    'per' => '1 Box', 'price' => 5000, 'old_price' => 5000, 'image' => null, 'emoji' => '🎇'
                ],
                (object)[
                    'id' => 4, 'code' => '1', 'name' => '2 3/4" Kuruvi', 'category' => 'FLASH LIGHT CRACKERS',
                    'per' => '1 Pkt', 'price' => 6, 'old_price' => 30, 'image' => null, 'emoji' => '🧨'
                ],
                (object)[
                    'id' => 5, 'code' => '2', 'name' => '3 1/2" Lakshmi', 'category' => 'FLASH LIGHT CRACKERS',
                    'per' => '1 Pkt', 'price' => 12, 'old_price' => 60, 'image' => null, 'emoji' => '🧨'
                ]
            ];
            $allProducts = collect($dummyData);
        }

        $categories = $allProducts->pluck('category', 'category')->toArray();
        $productsByCategory = $allProducts->groupBy('category');

        return view('quick-enquiry', compact('categories', 'productsByCategory'));
    }
}
