<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Console\Command;

class SeedProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seed:products';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed the products and categories table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Seeding products and categories...');

        // Create categories
        $chandelier = Category::firstOrCreate(['name' => 'Chandeliers']);
        $pendant = Category::firstOrCreate(['name' => 'Pendant Lights']);
        $floor = Category::firstOrCreate(['name' => 'Floor Lamps']);
        $table = Category::firstOrCreate(['name' => 'Table Lamps']);
        $wall = Category::firstOrCreate(['name' => 'Wall Sconces']);

        // Chandelier products
        Product::firstOrCreate(
            ['name' => 'Crystal Elegance Chandelier'],
            [
                'category_id' => $chandelier->id,
                'description' => 'Stunning crystal chandelier with 12 arms, perfect for grand entryways and formal dining rooms. Features premium K9 crystal drops and brass fittings.',
                'price' => 549.99,
                'stock' => 8,
                'image' => 'products/chandelier-1.jpg',
            ]
        );

        Product::firstOrCreate(
            ['name' => 'Modern Minimalist Chandelier'],
            [
                'category_id' => $chandelier->id,
                'description' => 'Contemporary chandelier with sleek geometric lines and warm gold accents. Perfect for modern living spaces and minimalist interiors.',
                'price' => 349.99,
                'stock' => 12,
                'image' => 'products/chandelier-2.jpg',
            ]
        );

        Product::firstOrCreate(
            ['name' => 'Vintage Bronze Chandelier'],
            [
                'category_id' => $chandelier->id,
                'description' => 'Timeless bronze chandelier with ornate details inspired by European heritage. Ideal for traditional and transitional home styles.',
                'price' => 449.99,
                'stock' => 6,
                'image' => 'products/chandelier-3.jpg',
            ]
        );

        // Pendant lights
        Product::firstOrCreate(
            ['name' => 'Industrial Pendant Cluster'],
            [
                'category_id' => $pendant->id,
                'description' => 'Set of 3 industrial-style pendant lights with metal shades and Edison bulbs. Perfect over kitchen islands and dining tables.',
                'price' => 199.99,
                'stock' => 15,
                'image' => 'products/pendant-1.jpg',
            ]
        );

        Product::firstOrCreate(
            ['name' => 'Glass Dome Pendant'],
            [
                'category_id' => $pendant->id,
                'description' => 'Elegant glass dome pendant with brushed gold hardware. Creates warm ambient light perfect for any room.',
                'price' => 129.99,
                'stock' => 20,
                'image' => 'products/pendant-2.jpg',
            ]
        );

        Product::firstOrCreate(
            ['name' => 'Sculptural Ceramic Pendant'],
            [
                'category_id' => $pendant->id,
                'description' => 'Handcrafted ceramic pendant light with artistic glaze. Each piece is unique and adds artisanal charm to any space.',
                'price' => 159.99,
                'stock' => 10,
                'image' => 'products/pendant-3.jpg',
            ]
        );

        // Floor lamps
        Product::firstOrCreate(
            ['name' => 'Arc Floor Lamp Gold'],
            [
                'category_id' => $floor->id,
                'description' => 'Classic arc floor lamp with gold finish and cream linen shade. Perfect for reading corners and contemporary spaces.',
                'price' => 249.99,
                'stock' => 10,
                'image' => 'products/floor-1.jpg',
            ]
        );

        Product::firstOrCreate(
            ['name' => 'Tripod Floor Lamp Natural'],
            [
                'category_id' => $floor->id,
                'description' => 'Scandinavian-inspired tripod lamp with natural wood legs and adjustable shade. Adds warmth to any living space.',
                'price' => 189.99,
                'stock' => 14,
                'image' => 'products/floor-2.jpg',
            ]
        );

        Product::firstOrCreate(
            ['name' => 'Modern Standing Light'],
            [
                'category_id' => $floor->id,
                'description' => 'Sleek black metal floor lamp with dimmable LED technology. Energy efficient and perfect for contemporary homes.',
                'price' => 179.99,
                'stock' => 18,
                'image' => 'products/floor-3.jpg',
            ]
        );

        // Table lamps
        Product::firstOrCreate(
            ['name' => 'Ceramic Base Table Lamp'],
            [
                'category_id' => $table->id,
                'description' => 'Beautiful ceramic table lamp with textured base and classic drum shade. Perfect for bedroom nightstands and desks.',
                'price' => 109.99,
                'stock' => 25,
                'image' => 'products/table-1.jpg',
            ]
        );

        Product::firstOrCreate(
            ['name' => 'Gold Accent Table Lamp'],
            [
                'category_id' => $table->id,
                'description' => 'Luxury table lamp with polished gold base and pleated cream shade. Adds elegance to any room.',
                'price' => 139.99,
                'stock' => 16,
                'image' => 'products/table-2.jpg',
            ]
        );

        Product::firstOrCreate(
            ['name' => 'Crystal Glass Table Lamp'],
            [
                'category_id' => $table->id,
                'description' => 'Elegant crystal glass table lamp with warm glow. Perfect for creating ambient lighting in living rooms.',
                'price' => 119.99,
                'stock' => 22,
                'image' => 'products/table-3.jpg',
            ]
        );

        // Wall sconces
        Product::firstOrCreate(
            ['name' => 'Brass Wall Sconce Pair'],
            [
                'category_id' => $wall->id,
                'description' => 'Pair of brass wall sconces with frosted glass. Perfect for flanking mirrors or creating ambient bathroom lighting.',
                'price' => 179.99,
                'stock' => 12,
                'image' => 'products/sconce-1.jpg',
            ]
        );

        Product::firstOrCreate(
            ['name' => 'Modern Black Wall Light'],
            [
                'category_id' => $wall->id,
                'description' => 'Minimalist black wall sconce with adjustable arm. Perfect for bedside reading and hallway lighting.',
                'price' => 89.99,
                'stock' => 20,
                'image' => 'products/sconce-2.jpg',
            ]
        );

        Product::firstOrCreate(
            ['name' => 'Vintage Copper Sconce'],
            [
                'category_id' => $wall->id,
                'description' => 'Handcrafted copper wall sconce with warm patina finish. Adds character and vintage charm to any space.',
                'price' => 99.99,
                'stock' => 18,
                'image' => 'products/sconce-3.jpg',
            ]
        );

        $this->info('✅ Successfully seeded products and categories!');
    }
}
