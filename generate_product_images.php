<?php
/**
 * Generate product images using PHP GD library
 * Run with: php generate_product_images.php
 */

$productsDir = __DIR__ . '/public/products';
if (!is_dir($productsDir)) {
    mkdir($productsDir, 0755, true);
}

// Luminos brand colors (RGB)
$colors = [
    'navy' => [26, 35, 50],
    'gold' => [212, 165, 116],
    'cream' => [245, 243, 240],
    'dark_gold' => [194, 149, 99],
];

// Product configurations
$products = [
    ['file' => 'chandelier-1.jpg', 'title' => 'Crystal Elegance', 'accent' => 'gold', 'category' => 'Chandeliers'],
    ['file' => 'chandelier-2.jpg', 'title' => 'Modern Minimalist', 'accent' => 'dark_gold', 'category' => 'Chandeliers'],
    ['file' => 'chandelier-3.jpg', 'title' => 'Vintage Bronze', 'accent' => 'gold', 'category' => 'Chandeliers'],
    ['file' => 'pendant-1.jpg', 'title' => 'Industrial Pendant', 'accent' => 'gold', 'category' => 'Pendants'],
    ['file' => 'pendant-2.jpg', 'title' => 'Glass Dome', 'accent' => 'dark_gold', 'category' => 'Pendants'],
    ['file' => 'pendant-3.jpg', 'title' => 'Sculptural Ceramic', 'accent' => 'gold', 'category' => 'Pendants'],
    ['file' => 'floor-1.jpg', 'title' => 'Arc Floor Lamp', 'accent' => 'gold', 'category' => 'Floor Lamps'],
    ['file' => 'floor-2.jpg', 'title' => 'Tripod Floor Lamp', 'accent' => 'dark_gold', 'category' => 'Floor Lamps'],
    ['file' => 'floor-3.jpg', 'title' => 'Modern Standing', 'accent' => 'gold', 'category' => 'Floor Lamps'],
    ['file' => 'table-1.jpg', 'title' => 'Ceramic Base', 'accent' => 'gold', 'category' => 'Table Lamps'],
    ['file' => 'table-2.jpg', 'title' => 'Gold Accent', 'accent' => 'dark_gold', 'category' => 'Table Lamps'],
    ['file' => 'table-3.jpg', 'title' => 'Crystal Glass', 'accent' => 'gold', 'category' => 'Table Lamps'],
    ['file' => 'sconce-1.jpg', 'title' => 'Brass Wall Sconce', 'accent' => 'gold', 'category' => 'Wall Sconces'],
    ['file' => 'sconce-2.jpg', 'title' => 'Modern Wall Light', 'accent' => 'dark_gold', 'category' => 'Wall Sconces'],
    ['file' => 'sconce-3.jpg', 'title' => 'Vintage Copper', 'accent' => 'gold', 'category' => 'Wall Sconces'],
];

foreach ($products as $product) {
    $width = 400;
    $height = 500;
    
    // Create image
    $img = imagecreatetruecolor($width, $height);
    
    // Get colors
    $navyColor = imagecolorallocate($img, ...$colors['navy']);
    $accentColor = imagecolorallocate($img, ...$colors[$product['accent']]);
    $creamColor = imagecolorallocate($img, ...$colors['cream']);
    
    // Fill background with navy
    imagefill($img, 0, 0, $navyColor);
    
    // Create gradient effect (navy to accent color)
    for ($y = 0; $y < $height; $y++) {
        $ratio = $y / $height;
        $r = (int)(26 + (($colors[$product['accent']][0] - 26) * $ratio));
        $g = (int)(35 + (($colors[$product['accent']][1] - 35) * $ratio));
        $b = (int)(50 + (($colors[$product['accent']][2] - 50) * $ratio));
        
        $lineColor = imagecolorallocate($img, $r, $g, $b);
        imageline($img, 0, $y, $width, $y, $lineColor);
    }
    
    // Draw decorative circle (representing light bulb)
    $centerX = $width / 2;
    $centerY = $height / 3;
    $radius = 60;
    
    // Circle outline in cream
    imagefilledellipse($img, $centerX, $centerY, $radius * 2, $radius * 2, $accentColor);
    imageellipse($img, $centerX, $centerY, $radius * 2, $radius * 2, $creamColor);
    
    // Shine effect
    imagefilledellipse($img, $centerX - 30, $centerY - 30, 40, 40, $creamColor);
    
    // Add text - category
    $categoryText = $product['category'];
    $categorySize = 14;
    $categoryX = $centerX - (strlen($categoryText) * 4);
    $categoryY = $height - 120;
    imagestring($img, 2, $categoryX, $categoryY, $categoryText, $accentColor);
    
    // Add text - product title
    $titleText = $product['title'];
    $titleSize = 16;
    $titleX = $centerX - (strlen($titleText) * 4);
    $titleY = $height - 60;
    imagestring($img, 3, $titleX, $titleY, $titleText, $creamColor);
    
    // Save image
    $filepath = $productsDir . '/' . $product['file'];
    imagejpeg($img, $filepath, 85);
    imagedestroy($img);
    
    echo "✓ Created {$product['file']}\n";
}

echo "\n✅ Successfully created " . count($products) . " product images!\n";
echo "Location: $productsDir\n";
?>
