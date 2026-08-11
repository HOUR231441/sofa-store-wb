<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
    $products = [
    ['Classic Sofa','classic-sofa','Indoor','Studio LK','FSC Certified','Low profile modular sofa with deep cushions and a calm architectural line.',4290,'sofa1.png','Linen blend, walnut base','320 × 105 × 72 cm'],

    ['Normal Sofa','normal-sofa','Indoor','M. Laurent','OEKO-TEX','Soft rounded lounge sofa designed for open living rooms and hotel spaces.',3890,'sofa2.png','Bouclé fabric, steel frame','285 × 98 × 70 cm'],

    ['Terra Outdoor Sofa','terra-outdoor-sofa','Outdoor','Studio HOUR','Outdoor Rated','Weather-friendly sofa with removable cushions and powder-coated frame.',3490,'sofa3.png','Outdoor fabric, aluminium','300 × 100 × 75 cm'],

    ['Nero Sectional Sofa','nero-sectional-sofa','Indoor','Elena Park','FSC Certified','Premium sectional sofa with chaise module and clean stitched panels.',4990,'sofa4.png','Leather, oak base','360 × 170 × 73 cm'],

    ['Siena Compact Sofa','siena-compact-sofa','Indoor','A. Rossi','OEKO-TEX','Compact three-seater for apartments, reception rooms, and studio spaces.',2290,'sofa5.png','Textured fabric, timber frame','220 × 92 × 76 cm'],

    ['Maris Patio Sofa','maris-patio-sofa','Outdoor','M. Laurent','Outdoor Rated','Relaxed outdoor sofa made for terraces, patios, and poolside areas.',3190,'sofa6.png','Rope weave, aluminium','260 × 96 × 74 cm'],

    ['Luna Comfort Sofa','luna-comfort-sofa','Indoor','Studio LK','FSC Certified','Soft family sofa with wide seats and comfortable back cushions.',2790,'sofa1.png','Premium fabric, timber legs','260 × 100 × 76 cm'],

    ['Oslo Corner Sofa','oslo-corner-sofa','Indoor','Nord Design','OEKO-TEX','Large corner sofa for modern apartments and open living areas.',3590,'sofa2.png','Grey fabric, steel frame','310 × 180 × 75 cm'],

    ['Aria Lounge Sofa','aria-lounge-sofa','Indoor','Studio LK','FSC Certified','Elegant lounge sofa with clean lines and soft cushions.',2990,'sofa3.png','Linen blend, oak base','280 × 98 × 74 cm'],

    ['Breeze Outdoor Sofa','breeze-outdoor-sofa','Outdoor','M. Laurent','Outdoor Rated','Outdoor sofa designed for patios, balconies, and garden spaces.',3390,'sofa4.png','Outdoor fabric, aluminium frame','290 × 100 × 75 cm'],
];

        foreach ($products as $p) {
            $product = Product::firstOrNew(['slug' => $p[1]]);

            $product->fill([
                'name'=>$p[0], 'slug'=>$p[1], 'category'=>$p[2], 'designer'=>$p[3],
                'certification'=>$p[4], 'description'=>$p[5], 'price'=>$p[6], 'image'=>$p[7],
                'material'=>$p[8], 'dimensions'=>$p[9]
            ]);

            if (! $product->exists) {
                $product->stock = 10;
            }

            $product->save();
        }
    }
}
