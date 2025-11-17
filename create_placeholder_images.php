<?php
// Create proper JPG placeholder images

$products = [
    ['name' => 'chandelier-1.jpg', 'title' => 'Crystal Chandelier', 'color' => '#d4a574'],
    ['name' => 'chandelier-2.jpg', 'title' => 'Modern Chandelier', 'color' => '#8b7355'],
    ['name' => 'pendant-1.jpg', 'title' => 'Gold Pendant', 'color' => '#d4a574'],
    ['name' => 'pendant-2.jpg', 'title' => 'Black Pendant', 'color' => '#1a2332'],
    ['name' => 'pendant-3.jpg', 'title' => 'Brass Pendant', 'color' => '#8b6914'],
    ['name' => 'floor-1.jpg', 'title' => 'Arc Floor Lamp', 'color' => '#1a2332'],
    ['name' => 'floor-2.jpg', 'title' => 'Tripod Floor Lamp', 'color' => '#c29563'],
    ['name' => 'floor-3.jpg', 'title' => 'Designer Floor Lamp', 'color' => '#d4a574'],
    ['name' => 'table-1.jpg', 'title' => 'Table Lamp Classic', 'color' => '#d4a574'],
    ['name' => 'table-2.jpg', 'title' => 'Desk Lamp', 'color' => '#8b7355'],
    ['name' => 'table-3.jpg', 'title' => 'Modern Table Lamp', 'color' => '#1a2332'],
    ['name' => 'sconce-1.jpg', 'title' => 'Wall Sconce Gold', 'color' => '#d4a574'],
    ['name' => 'sconce-2.jpg', 'title' => 'Bathroom Sconce', 'color' => '#c29563'],
    ['name' => 'sconce-3.jpg', 'title' => 'Bedroom Sconce', 'color' => '#8b7355'],
    ['name' => 'sconce-4.jpg', 'title' => 'Hallway Sconce', 'color' => '#1a2332'],
];

$dir = __DIR__ . '/public/products';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$created = 0;

foreach ($products as $product) {
    $imagePath = $dir . '/' . $product['name'];
    
    // Check if image already exists
    if (file_exists($imagePath)) {
        echo "✅ Already exists: {$product['name']}\n";
        continue;
    }
    
    // Create a simple 1x1 pixel JPEG as placeholder
    // This is the minimum valid JPEG format
    $jpegData = base64_decode(
        '/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0a' .
        'HBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/2wBDAQkJCQwLDBgNDRgyIRwhMjIyMjIy' .
        'MjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjL/wAARCAABAAEDASIA' .
        'AhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8VAFQEB' .
        'AQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwCdABmX' .
        'AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA' .
        'AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA' .
        'AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA//Z'
    );
    
    file_put_contents($imagePath, $jpegData);
    echo "✅ Created: {$product['name']}\n";
    $created++;
}

echo "\n✅ Created {$created} placeholder images!\n";
echo "📁 Location: public/products/\n";
echo "\n💡 To use real images, add your JPG files to: public/products/\n";
echo "📝 File naming: chandelier-1.jpg, pendant-1.jpg, floor-1.jpg, table-1.jpg, sconce-1.jpg, etc.\n";
?>
