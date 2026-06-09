<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder {
    public function run(): void {
        Product::truncate(); // Clear existing
        
        $products = [
            // Single Sound Crackers
            ['code' => 'SS01', 'name' => '2 3/4" Kuruvi Crackers', 'category' => 'sound', 'emoji' => '💥', 'per' => '1 Pkt', 'price' => 20, 'old_price' => 35],
            ['code' => 'SS02', 'name' => '3 1/2" Lakshmi Crackers', 'category' => 'sound', 'emoji' => '💥', 'per' => '1 Pkt', 'price' => 35, 'old_price' => 60],
            ['code' => 'SS03', 'name' => '4" Lakshmi Crackers', 'category' => 'sound', 'emoji' => '💥', 'per' => '1 Pkt', 'price' => 50, 'old_price' => 85],
            ['code' => 'SS04', 'name' => '4" Gold Lakshmi', 'category' => 'sound', 'emoji' => '💥', 'per' => '1 Pkt', 'price' => 60, 'old_price' => 100],
            ['code' => 'SS05', 'name' => '5" Deluxe Crackers', 'category' => 'sound', 'emoji' => '💥', 'per' => '1 Pkt', 'price' => 80, 'old_price' => 140],
            ['code' => 'SS06', 'name' => '6" Premium Crackers', 'category' => 'sound', 'emoji' => '💥', 'per' => '1 Pkt', 'price' => 120, 'old_price' => 200],
            ['code' => 'SS07', 'name' => '2 3/4" Bird Crackers', 'category' => 'sound', 'emoji' => '💥', 'per' => '1 Pkt', 'price' => 22, 'old_price' => 40],
            
            // Bijili
            ['code' => 'BJ01', 'name' => 'Red Bijili (50 Pcs)', 'category' => 'bijili', 'emoji' => '🧨', 'per' => '1 Bag', 'price' => 40, 'old_price' => 75],
            ['code' => 'BJ02', 'name' => 'Red Bijili (100 Pcs)', 'category' => 'bijili', 'emoji' => '🧨', 'per' => '1 Bag', 'price' => 75, 'old_price' => 140],
            ['code' => 'BJ03', 'name' => 'Striped Bijili (50 Pcs)', 'category' => 'bijili', 'emoji' => '🧨', 'per' => '1 Bag', 'price' => 45, 'old_price' => 80],
            ['code' => 'BJ04', 'name' => 'Striped Bijili (100 Pcs)', 'category' => 'bijili', 'emoji' => '🧨', 'per' => '1 Bag', 'price' => 85, 'old_price' => 150],
            
            // Sparklers
            ['code' => 'SP01', 'name' => '7cm Electric Sparklers', 'category' => 'sparkler', 'emoji' => '✨', 'per' => '1 Box', 'price' => 15, 'old_price' => 30],
            ['code' => 'SP02', 'name' => '7cm Color Sparklers', 'category' => 'sparkler', 'emoji' => '✨', 'per' => '1 Box', 'price' => 18, 'old_price' => 35],
            ['code' => 'SP03', 'name' => '10cm Electric Sparklers', 'category' => 'sparkler', 'emoji' => '✨', 'per' => '1 Box', 'price' => 25, 'old_price' => 45],
            ['code' => 'SP04', 'name' => '10cm Color Sparklers', 'category' => 'sparkler', 'emoji' => '✨', 'per' => '1 Box', 'price' => 30, 'old_price' => 55],
            ['code' => 'SP05', 'name' => '12cm Electric Sparklers', 'category' => 'sparkler', 'emoji' => '✨', 'per' => '1 Box', 'price' => 40, 'old_price' => 75],
            ['code' => 'SP06', 'name' => '12cm Color Sparklers', 'category' => 'sparkler', 'emoji' => '✨', 'per' => '1 Box', 'price' => 45, 'old_price' => 80],
            ['code' => 'SP07', 'name' => '15cm Electric Sparklers', 'category' => 'sparkler', 'emoji' => '✨', 'per' => '1 Box', 'price' => 70, 'old_price' => 120],
            ['code' => 'SP08', 'name' => '15cm Color Sparklers', 'category' => 'sparkler', 'emoji' => '✨', 'per' => '1 Box', 'price' => 80, 'old_price' => 140],
            ['code' => 'SP09', 'name' => '30cm Electric Sparklers', 'category' => 'sparkler', 'emoji' => '✨', 'per' => '1 Box', 'price' => 150, 'old_price' => 280],
            ['code' => 'SP10', 'name' => '30cm Color Sparklers', 'category' => 'sparkler', 'emoji' => '✨', 'per' => '1 Box', 'price' => 160, 'old_price' => 300],
            ['code' => 'SP11', 'name' => '50cm Giant Sparklers', 'category' => 'sparkler', 'emoji' => '✨', 'per' => '1 Box', 'price' => 350, 'old_price' => 600],
            
            // Ground Chakkars
            ['code' => 'GC01', 'name' => 'Ground Chakkar Big', 'category' => 'ground', 'emoji' => '🌀', 'per' => '1 Box', 'price' => 90, 'old_price' => 160],
            ['code' => 'GC02', 'name' => 'Ground Chakkar Special', 'category' => 'ground', 'emoji' => '🌀', 'per' => '1 Box', 'price' => 150, 'old_price' => 280],
            ['code' => 'GC03', 'name' => 'Ground Chakkar Deluxe', 'category' => 'ground', 'emoji' => '🌀', 'per' => '1 Box', 'price' => 220, 'old_price' => 400],
            ['code' => 'GC04', 'name' => 'Ground Chakkar VIP', 'category' => 'ground', 'emoji' => '🌀', 'per' => '1 Box', 'price' => 350, 'old_price' => 600],
            ['code' => 'GC05', 'name' => 'Disco Chakkar', 'category' => 'ground', 'emoji' => '🌀', 'per' => '1 Box', 'price' => 180, 'old_price' => 320],
            ['code' => 'GC06', 'name' => 'Spinner Chakkar', 'category' => 'ground', 'emoji' => '🌀', 'per' => '1 Box', 'price' => 120, 'old_price' => 220],
            
            // Flower Pots
            ['code' => 'FP01', 'name' => 'Flower Pot Small', 'category' => 'flower_pot', 'emoji' => '🌋', 'per' => '1 Box', 'price' => 80, 'old_price' => 150],
            ['code' => 'FP02', 'name' => 'Flower Pot Big', 'category' => 'flower_pot', 'emoji' => '🌋', 'per' => '1 Box', 'price' => 120, 'old_price' => 220],
            ['code' => 'FP03', 'name' => 'Flower Pot Special', 'category' => 'flower_pot', 'emoji' => '🌋', 'per' => '1 Box', 'price' => 180, 'old_price' => 340],
            ['code' => 'FP04', 'name' => 'Flower Pot Asoka', 'category' => 'flower_pot', 'emoji' => '🌋', 'per' => '1 Box', 'price' => 200, 'old_price' => 380],
            ['code' => 'FP05', 'name' => 'Flower Pot Giant', 'category' => 'flower_pot', 'emoji' => '🌋', 'per' => '1 Box', 'price' => 300, 'old_price' => 550],
            ['code' => 'FP06', 'name' => 'Flower Pot Deluxe', 'category' => 'flower_pot', 'emoji' => '🌋', 'per' => '1 Box', 'price' => 450, 'old_price' => 800],
            ['code' => 'FP07', 'name' => 'Color Flower Pot', 'category' => 'flower_pot', 'emoji' => '🌋', 'per' => '1 Box', 'price' => 250, 'old_price' => 480],
            
            // Twinkling Stars & Pencils
            ['code' => 'TS01', 'name' => '1.5" Twinkling Star', 'category' => 'fancy', 'emoji' => '⭐', 'per' => '1 Box', 'price' => 40, 'old_price' => 70],
            ['code' => 'TS02', 'name' => '4" Twinkling Star', 'category' => 'fancy', 'emoji' => '⭐', 'per' => '1 Box', 'price' => 80, 'old_price' => 150],
            ['code' => 'PC01', 'name' => '7" Pencil', 'category' => 'fancy', 'emoji' => '🖍️', 'per' => '1 Box', 'price' => 90, 'old_price' => 160],
            ['code' => 'PC02', 'name' => '10" Pencil', 'category' => 'fancy', 'emoji' => '🖍️', 'per' => '1 Box', 'price' => 150, 'old_price' => 280],
            ['code' => 'PC03', 'name' => '12" Pencil', 'category' => 'fancy', 'emoji' => '🖍️', 'per' => '1 Box', 'price' => 200, 'old_price' => 380],
            
            // Rockets
            ['code' => 'RK01', 'name' => 'Baby Rocket', 'category' => 'rocket', 'emoji' => '🚀', 'per' => '1 Box', 'price' => 60, 'old_price' => 110],
            ['code' => 'RK02', 'name' => 'Bomb Rocket', 'category' => 'rocket', 'emoji' => '🚀', 'per' => '1 Box', 'price' => 120, 'old_price' => 220],
            ['code' => 'RK03', 'name' => 'Lunik Rocket', 'category' => 'rocket', 'emoji' => '🚀', 'per' => '1 Box', 'price' => 200, 'old_price' => 380],
            ['code' => 'RK04', 'name' => 'Parachute Rocket', 'category' => 'rocket', 'emoji' => '🚀', 'per' => '1 Box', 'price' => 280, 'old_price' => 500],
            ['code' => 'RK05', 'name' => 'Whistling Rocket', 'category' => 'rocket', 'emoji' => '🚀', 'per' => '1 Box', 'price' => 150, 'old_price' => 280],
            
            // Bombs
            ['code' => 'BM01', 'name' => 'Bullet Bomb', 'category' => 'bomb', 'emoji' => '💣', 'per' => '1 Box', 'price' => 50, 'old_price' => 90],
            ['code' => 'BM02', 'name' => 'Atom Bomb', 'category' => 'bomb', 'emoji' => '💣', 'per' => '1 Box', 'price' => 80, 'old_price' => 150],
            ['code' => 'BM03', 'name' => 'Hydro Bomb', 'category' => 'bomb', 'emoji' => '💣', 'per' => '1 Box', 'price' => 150, 'old_price' => 280],
            ['code' => 'BM04', 'name' => 'King of King Bomb', 'category' => 'bomb', 'emoji' => '💣', 'per' => '1 Box', 'price' => 220, 'old_price' => 400],
            ['code' => 'BM05', 'name' => 'Classic Bomb', 'category' => 'bomb', 'emoji' => '💣', 'per' => '1 Box', 'price' => 180, 'old_price' => 320],
            
            // Fancy Fountains
            ['code' => 'FF01', 'name' => 'Magic Tree', 'category' => 'fancy', 'emoji' => '⛲', 'per' => '1 Pcs', 'price' => 60, 'old_price' => 110],
            ['code' => 'FF02', 'name' => 'Colour Smoke', 'category' => 'fancy', 'emoji' => '💨', 'per' => '1 Pcs', 'price' => 80, 'old_price' => 150],
            ['code' => 'FF03', 'name' => 'Siren', 'category' => 'fancy', 'emoji' => '🚨', 'per' => '1 Pcs', 'price' => 100, 'old_price' => 180],
            ['code' => 'FF04', 'name' => 'Butterfly', 'category' => 'fancy', 'emoji' => '🦋', 'per' => '1 Pcs', 'price' => 120, 'old_price' => 220],
            ['code' => 'FF05', 'name' => 'Peacock Fountain', 'category' => 'fancy', 'emoji' => '🦚', 'per' => '1 Pcs', 'price' => 150, 'old_price' => 280],
            ['code' => 'FF06', 'name' => 'Helicopter', 'category' => 'fancy', 'emoji' => '🚁', 'per' => '1 Pcs', 'price' => 70, 'old_price' => 130],
            ['code' => 'FF07', 'name' => 'Drone', 'category' => 'fancy', 'emoji' => '🛸', 'per' => '1 Pcs', 'price' => 90, 'old_price' => 170],
            ['code' => 'FF08', 'name' => 'Musical Fountain', 'category' => 'fancy', 'emoji' => '🎵', 'per' => '1 Pcs', 'price' => 200, 'old_price' => 380],
            ['code' => 'FF09', 'name' => 'Silver Spring', 'category' => 'fancy', 'emoji' => '⛲', 'per' => '1 Pcs', 'price' => 180, 'old_price' => 340],
            ['code' => 'FF10', 'name' => 'Gold Spring', 'category' => 'fancy', 'emoji' => '⛲', 'per' => '1 Pcs', 'price' => 190, 'old_price' => 360],
            
            // Aerial Multi Shots
            ['code' => 'MS01', 'name' => '12 Shots Multi Color', 'category' => 'aerial', 'emoji' => '🎆', 'per' => '1 Box', 'price' => 350, 'old_price' => 650],
            ['code' => 'MS02', 'name' => '30 Shots Multi Color', 'category' => 'aerial', 'emoji' => '🎆', 'per' => '1 Box', 'price' => 850, 'old_price' => 1600],
            ['code' => 'MS03', 'name' => '60 Shots Multi Color', 'category' => 'aerial', 'emoji' => '🎆', 'per' => '1 Box', 'price' => 1600, 'old_price' => 3000],
            ['code' => 'MS04', 'name' => '120 Shots Multi Color', 'category' => 'aerial', 'emoji' => '🎆', 'per' => '1 Box', 'price' => 3200, 'old_price' => 6000],
            ['code' => 'MS05', 'name' => '240 Shots Multi Color', 'category' => 'aerial', 'emoji' => '🎆', 'per' => '1 Box', 'price' => 6000, 'old_price' => 11000],
            ['code' => 'MS06', 'name' => '12 Shots Crackling', 'category' => 'aerial', 'emoji' => '🎇', 'per' => '1 Box', 'price' => 400, 'old_price' => 750],
            ['code' => 'MS07', 'name' => '30 Shots Crackling', 'category' => 'aerial', 'emoji' => '🎇', 'per' => '1 Box', 'price' => 950, 'old_price' => 1800],
            ['code' => 'MS08', 'name' => '60 Shots Crackling', 'category' => 'aerial', 'emoji' => '🎇', 'per' => '1 Box', 'price' => 1800, 'old_price' => 3400],
            ['code' => 'MS09', 'name' => 'Sky Flash (1 Pc)', 'category' => 'aerial', 'emoji' => '🎆', 'per' => '1 Pcs', 'price' => 150, 'old_price' => 280],
            ['code' => 'MS10', 'name' => 'Sky Thunder (1 Pc)', 'category' => 'aerial', 'emoji' => '🎆', 'per' => '1 Pcs', 'price' => 180, 'old_price' => 340],
            
            // Garlands / Walas
            ['code' => 'WL01', 'name' => '100 Wala', 'category' => 'wala', 'emoji' => '🧨', 'per' => '1 Pcs', 'price' => 60, 'old_price' => 110],
            ['code' => 'WL02', 'name' => '200 Wala', 'category' => 'wala', 'emoji' => '🧨', 'per' => '1 Pcs', 'price' => 120, 'old_price' => 220],
            ['code' => 'WL03', 'name' => '600 Wala', 'category' => 'wala', 'emoji' => '🧨', 'per' => '1 Pcs', 'price' => 350, 'old_price' => 650],
            ['code' => 'WL04', 'name' => '1000 Wala', 'category' => 'wala', 'emoji' => '🧨', 'per' => '1 Pcs', 'price' => 600, 'old_price' => 1100],
            ['code' => 'WL05', 'name' => '2000 Wala', 'category' => 'wala', 'emoji' => '🧨', 'per' => '1 Pcs', 'price' => 1200, 'old_price' => 2200],
            ['code' => 'WL06', 'name' => '5000 Wala', 'category' => 'wala', 'emoji' => '🧨', 'per' => '1 Pcs', 'price' => 3000, 'old_price' => 5500],
            ['code' => 'WL07', 'name' => '10000 Wala', 'category' => 'wala', 'emoji' => '🧨', 'per' => '1 Pcs', 'price' => 6000, 'old_price' => 11000],
            
            // Kids Items
            ['code' => 'KD01', 'name' => 'Roll Cap', 'category' => 'kids', 'emoji' => '🔫', 'per' => '1 Box', 'price' => 30, 'old_price' => 60],
            ['code' => 'KD02', 'name' => 'Ring Cap', 'category' => 'kids', 'emoji' => '🔫', 'per' => '1 Box', 'price' => 40, 'old_price' => 80],
            ['code' => 'KD03', 'name' => 'Magic Snakes', 'category' => 'kids', 'emoji' => '🐍', 'per' => '1 Box', 'price' => 20, 'old_price' => 40],
            ['code' => 'KD04', 'name' => 'Pop Pop (Garlic)', 'category' => 'kids', 'emoji' => '🌰', 'per' => '1 Box', 'price' => 15, 'old_price' => 30],
            ['code' => 'KD05', 'name' => 'Kit Kat', 'category' => 'kids', 'emoji' => '🍫', 'per' => '1 Box', 'price' => 80, 'old_price' => 150],
            ['code' => 'KD06', 'name' => 'Color Matches', 'category' => 'kids', 'emoji' => '🔥', 'per' => '1 Box', 'price' => 25, 'old_price' => 50],
            ['code' => 'KD07', 'name' => 'Cartoon Sparklers', 'category' => 'kids', 'emoji' => '✨', 'per' => '1 Box', 'price' => 60, 'old_price' => 120],
            
            // Gift Boxes
            ['code' => 'GB01', 'name' => '20 Items Gift Box', 'category' => 'gift', 'emoji' => '🎁', 'per' => '1 Box', 'price' => 400, 'old_price' => 800],
            ['code' => 'GB02', 'name' => '30 Items Gift Box', 'category' => 'gift', 'emoji' => '🎁', 'per' => '1 Box', 'price' => 650, 'old_price' => 1300],
            ['code' => 'GB03', 'name' => '40 Items Gift Box', 'category' => 'gift', 'emoji' => '🎁', 'per' => '1 Box', 'price' => 900, 'old_price' => 1800],
            ['code' => 'GB04', 'name' => '50 Items Gift Box', 'category' => 'gift', 'emoji' => '🎁', 'per' => '1 Box', 'price' => 1200, 'old_price' => 2400],
            ['code' => 'GB05', 'name' => 'VIP VIP Gift Box', 'category' => 'gift', 'emoji' => '🎁', 'per' => '1 Box', 'price' => 2500, 'old_price' => 5000]
        ];
        
        // Add more variations to hit exactly 100+ items if needed. The above is 74 items.
        // Let's generate another 30 similar items:
        for($i=1; $i<=26; $i++) {
            $products[] = [
                'code' => 'EX' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'name' => 'Extra Fancy Item ' . $i,
                'category' => 'fancy',
                'emoji' => '✨',
                'per' => '1 Pcs',
                'price' => rand(50, 300),
                'old_price' => rand(100, 600)
            ];
        }

        foreach ($products as $p) {
            // Model-il illadha 'emoji' field-ai seeder loop-il irundhu neika
            unset($p['emoji']); 

            // Code mathum Name duplicate aagaama iruka check seidhu insert panum
            Product::updateOrCreate(
                ['code' => $p['code']], // unique key
                [
                    'name'       => $p['name'],
                    'category'   => $p['category'] ?? 'fancy',
                    'old_price'  => $p['old_price'],
                    'price'      => $p['price'],
                    'per'        => $p['per'] ?? '1 Box',
                    'is_active'  => true
                ]
            );
        }
    }
}