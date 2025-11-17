<?php
// Create SVG placeholder images for products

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

foreach ($products as $product) {
    $svg = <<<SVG
<?xml version="1.0" encoding="UTF-8"?>
<svg width="400" height="500" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" style="stop-color:#f5f3f0;stop-opacity:1" />
      <stop offset="100%" style="stop-color:#e8dfd4;stop-opacity:1" />
    </linearGradient>
  </defs>
  <rect width="400" height="500" fill="url(#grad)"/>
  
  <!-- Light Bulb Icon -->
  <g transform="translate(200, 150)">
    <!-- Bulb -->
    <circle cx="0" cy="-30" r="45" fill="{$product['color']}" opacity="0.8"/>
    <!-- Glow -->
    <circle cx="0" cy="-30" r="50" fill="{$product['color']}" opacity="0.3"/>
    <!-- Base -->
    <rect x="-12" y="20" width="24" height="35" fill="{$product['color']}" opacity="0.9"/>
    <!-- Threads -->
    <line x1="-12" y1="25" x2="12" y2="25" stroke="{$product['color']}" stroke-width="2" opacity="0.7"/>
    <line x1="-12" y1="33" x2="12" y2="33" stroke="{$product['color']}" stroke-width="2" opacity="0.7"/>
    <line x1="-12" y1="41" x2="12" y2="41" stroke="{$product['color']}" stroke-width="2" opacity="0.7"/>
  </g>
  
  <!-- Product Name -->
  <text x="200" y="400" font-size="28" font-weight="bold" text-anchor="middle" fill="#1a2332" font-family="Georgia, serif">
    {$product['title']}
  </text>
  
  <!-- Luminos Branding -->
  <text x="200" y="450" font-size="14" text-anchor="middle" fill="#6b6b69" font-family="Arial, sans-serif">
    Premium Lighting Solutions
  </text>
</svg>
SVG;

    $imagePath = $dir . '/' . $product['name'];
    // Convert SVG to JPG by saving SVG first, then converting
    file_put_contents($imagePath . '.svg', $svg);
    
    // For now, let's create a simple HTML/CSS approach
    // We'll save the SVG as the image file
    file_put_contents($imagePath, $svg);
    echo "✅ Created: {$product['name']}\n";
}

echo "\n✅ All product images created successfully!\n";
echo "📁 Location: public/products/\n";
?>
