#!/usr/bin/env python3
"""
Generate sample product images for Luminos e-commerce shop.
This script creates placeholder images with the Luminos brand colors.
"""

import os
from PIL import Image, ImageDraw, ImageFont
import io

# Create products directory if it doesn't exist
products_dir = r'C:\xampp\htdocs\my-ecommerce-app\public\products'
os.makedirs(products_dir, exist_ok=True)

# Luminos brand colors
NAVY = '#1a2332'
GOLD = '#d4a574'
CREAM = '#f5f3f0'
DARK_GOLD = '#c29563'

# Product data
products = [
    # Chandeliers
    ('chandelier-1.jpg', 'Crystal Elegance\nChandelier', GOLD, 'chandeliers'),
    ('chandelier-2.jpg', 'Modern Minimalist\nChandelier', DARK_GOLD, 'chandeliers'),
    ('chandelier-3.jpg', 'Vintage Bronze\nChandelier', 'orange', 'chandeliers'),
    
    # Pendants
    ('pendant-1.jpg', 'Industrial\nPendant Cluster', GOLD, 'pendants'),
    ('pendant-2.jpg', 'Glass Dome\nPendant', DARK_GOLD, 'pendants'),
    ('pendant-3.jpg', 'Sculptural Ceramic\nPendant', GOLD, 'pendants'),
    
    # Floor Lamps
    ('floor-1.jpg', 'Arc Floor Lamp\nGold', GOLD, 'floor_lamps'),
    ('floor-2.jpg', 'Tripod Floor Lamp\nNatural', DARK_GOLD, 'floor_lamps'),
    ('floor-3.jpg', 'Modern Standing\nLight', GOLD, 'floor_lamps'),
    
    # Table Lamps
    ('table-1.jpg', 'Ceramic Base\nTable Lamp', GOLD, 'table_lamps'),
    ('table-2.jpg', 'Gold Accent\nTable Lamp', DARK_GOLD, 'table_lamps'),
    ('table-3.jpg', 'Crystal Glass\nTable Lamp', GOLD, 'table_lamps'),
    
    # Wall Sconces
    ('sconce-1.jpg', 'Brass Wall\nSconce Pair', GOLD, 'sconces'),
    ('sconce-2.jpg', 'Modern Black\nWall Light', DARK_GOLD, 'sconces'),
    ('sconce-3.jpg', 'Vintage Copper\nSconce', 'orange', 'sconces'),
]

def hex_to_rgb(hex_color):
    """Convert hex color to RGB tuple."""
    hex_color = hex_color.lstrip('#')
    return tuple(int(hex_color[i:i+2], 16) for i in (0, 2, 4))

def create_product_image(filename, title, accent_color, category):
    """Create a product placeholder image."""
    width, height = 400, 500
    
    # Convert hex colors to RGB
    try:
        accent_rgb = hex_to_rgb(accent_color)
    except (ValueError, AttributeError):
        accent_rgb = hex_to_rgb(GOLD)
    
    navy_rgb = hex_to_rgb(NAVY)
    cream_rgb = hex_to_rgb(CREAM)
    
    # Create image with gradient (simulate with solid color base and accent)
    img = Image.new('RGB', (width, height), navy_rgb)
    draw = ImageDraw.Draw(img)
    
    # Add gradient effect with rectangles
    for i in range(height):
        blend_factor = i / height
        r = int(navy_rgb[0] * (1 - blend_factor) + accent_rgb[0] * blend_factor)
        g = int(navy_rgb[1] * (1 - blend_factor) + accent_rgb[1] * blend_factor)
        b = int(navy_rgb[2] * (1 - blend_factor) + accent_rgb[2] * blend_factor)
        draw.line([(0, i), (width, i)], fill=(r, g, b))
    
    # Add decorative circle (lightbulb icon)
    circle_x, circle_y = width // 2, height // 3
    circle_radius = 60
    draw.ellipse(
        [circle_x - circle_radius, circle_y - circle_radius,
         circle_x + circle_radius, circle_y + circle_radius],
        fill=accent_rgb,
        outline=cream_rgb,
        width=3
    )
    
    # Add shine effect
    shine_radius = 20
    draw.ellipse(
        [circle_x - shine_radius - 20, circle_y - shine_radius - 20,
         circle_x - shine_radius + 20, circle_y - shine_radius + 20],
        fill=cream_rgb,
        outline=None
    )
    
    # Add title text
    try:
        # Try to use a better font if available
        title_font = ImageFont.truetype("arial.ttf", 24)
        category_font = ImageFont.truetype("arial.ttf", 14)
    except (OSError, IOError):
        # Fallback to default font
        title_font = ImageFont.load_default()
        category_font = ImageFont.load_default()
    
    # Draw category label
    category_text = category.replace('_', ' ').title()
    draw.text(
        (width // 2, height - 120),
        category_text,
        fill=accent_rgb,
        font=category_font,
        anchor="mm"
    )
    
    # Draw product title
    draw.multiline_text(
        (width // 2, height - 60),
        title,
        fill=cream_rgb,
        font=title_font,
        anchor="mm",
        align="center"
    )
    
    # Save image
    filepath = os.path.join(products_dir, filename)
    img.save(filepath, 'JPEG', quality=85)
    print(f"✓ Created {filename}")

# Generate all product images
print(f"Generating product images in: {products_dir}\n")
for filename, title, color, category in products:
    create_product_image(filename, title, color, category)

print(f"\n✅ Successfully created {len(products)} product images!")
print(f"Location: {products_dir}")
