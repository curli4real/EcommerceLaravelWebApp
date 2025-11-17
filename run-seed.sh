#!/bin/bash
cd /c/xampp/htdocs/my-ecommerce-app
php artisan db:seed --class=ProductSeeder
echo "Seeding completed"
