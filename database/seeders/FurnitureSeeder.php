<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Furniture;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FurnitureSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'bedroom'   => ['Bedroom', 'Fitted storage and furniture for bedrooms.'],
            'living'    => ['Living', 'Furniture for living rooms and shared spaces.'],
            'workspace' => ['Workspace', 'Desks and storage for home offices.'],
            'repair'    => ['Repair', 'Repairs, refinishing and modifications.'],
        ];

        foreach ($categories as $slug => [$name, $description]) {
            Category::create([
                'slug' => $slug,
                'name' => $name,
                'description' => $description,
            ]);
        }

        $items = [
            ['Beds', 'bedroom', 'Frames and headboards built to your dimensions.'],
            ['Bedside tables', 'bedroom', 'Compact units sized to fit beside your bed.'],
            ['Wardrobes', 'bedroom', 'Storage built to fit your bedroom space.'],
            ['Dressing tables', 'bedroom', 'Tables and storage planned around your room.'],
            ['Sofas', 'living', 'Seating made to suit your room and materials.'],
            ['Coffee tables', 'living', 'Tables sized for your seating arrangement.'],
            ['TV stands', 'living', 'Units planned around your screen and equipment.'],
            ['Shoe racks', 'living', 'Storage designed for your entrance space.'],
            ['Study desks', 'workspace', 'Desks planned around your equipment and space.'],
            ['Shelving units', 'workspace', 'Shelving built to fit your wall dimensions.'],
            ['Chair repairs', 'repair', 'Fixing loose joints, broken legs and worn seats.'],
            ['Table refinishing', 'repair', 'Sanding and refinishing tired table surfaces.'],
        ];

        foreach ($items as [$name, $slug, $description]) {
            Furniture::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => $description,
                'category_id' => Category::where('slug', $slug)->value('id'),
            ]);
        }
    }
}