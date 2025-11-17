<x-guest-layout>
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
    
    <!-- Hero Section with Luminos Branding -->
    <div class="bg-gradient-to-r from-[#1a2332] to-[#243447] text-white py-20 mb-12 relative overflow-hidden">
        <!-- Decorative background elements -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-[#d4a574]/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-[#d4a574]/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-2xl">
                <h1 class="text-5xl lg:text-6xl font-serif font-bold mb-4 text-[#d4a574]">Luminos</h1>
                <p class="text-xl font-light text-[#e8e3dd] italic mb-4">Illuminating Your Space, Defining Your Style.</p>
                <p class="text-base text-[#b0a89f] mb-6 leading-relaxed">Discover our curated selection of premium lighting fixtures, from elegant chandeliers to contemporary pendant lights. Each piece is handpicked for its exceptional craftsmanship, timeless design, and ability to transform any room into a sanctuary of elegance.</p>
                <div class="flex gap-4">
                    <a href="#featured" class="px-6 py-3 bg-[#d4a574] hover:bg-[#c29563] text-white font-medium rounded-sm transition-colors inline-block">
                        Shop Collection
                    </a>
                    <a href="#" class="px-6 py-3 border border-[#d4a574] text-[#d4a574] hover:bg-[#d4a574]/10 font-medium rounded-sm transition-colors inline-block">
                        Learn More
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Showcase Section -->
    <div class="bg-white dark:bg-[#0f1419] py-16 mb-12">
        <div class="container mx-auto px-4">
            <h3 class="text-3xl font-serif font-bold text-[#1a2332] dark:text-[#d4a574] mb-2 text-center">Shop by Category</h3>
            <div class="w-16 h-1 bg-gradient-to-r from-[#d4a574] to-transparent rounded mx-auto mb-12"></div>
            
            <div class="flex flex-wrap justify-center gap-6">
                <!-- View All Link -->
                <a href="{{ route('shop.index') }}#featured" class="group relative overflow-hidden rounded-lg shadow-lg hover:shadow-2xl transition-all w-48 h-56 transform hover:-translate-y-2 duration-300">
                    <div class="bg-gradient-to-br from-[#1a2332] to-[#d4a574] w-full h-full flex flex-col items-center justify-center relative group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-16 h-16 text-white mb-4 group-hover:text-[#d4a574] transition-colors" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm0-13c-2.76 0-5 2.24-5 5s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5z"/>
                        </svg>
                        <p class="text-white font-serif font-bold text-lg group-hover:text-[#d4a574] transition-colors text-center">All Products</p>
                    </div>
                </a>

                @php
                    $categories = \App\Models\Category::all();
                @endphp
                
                @forelse ($categories as $category)
                    @php
                        $firstProduct = $category->products()->first();
                        $imagePath = $firstProduct ? 'products/' . str_replace('products/', '', $firstProduct->image) : null;
                        $hasImage = $firstProduct && $imagePath && file_exists(public_path($imagePath));
                    @endphp
                    <a href="{{ route('shop.index', ['category' => $category->id]) }}#featured" class="group relative overflow-hidden rounded-lg shadow-lg hover:shadow-2xl transition-all w-48 h-56 transform hover:-translate-y-2 duration-300">
                        <!-- Background Image -->
                        @if ($hasImage)
                            <img src="{{ asset($imagePath) }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#1a2332] via-transparent to-transparent group-hover:from-[#1a2332]/80 transition-colors duration-300"></div>
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-[#1a2332] to-[#d4a574] group-hover:scale-110 transition-transform duration-300"></div>
                        @endif
                        
                        <!-- Content -->
                        <div class="absolute inset-0 flex flex-col items-center justify-end p-4">
                            <svg class="w-12 h-12 text-[#d4a574] mb-3 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm0-13c-2.76 0-5 2.24-5 5s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5z"/>
                            </svg>
                            <p class="text-white font-serif font-bold text-lg group-hover:text-[#d4a574] transition-colors text-center">{{ $category->name }}</p>
                            @if ($firstProduct)
                                <p class="text-[#d4a574] text-xs mt-2 opacity-0 group-hover:opacity-100 transition-opacity">View Collection</p>
                            @endif
                        </div>
                    </a>
                @empty
                    <p class="col-span-full text-center text-[#6b6b69] py-8">No categories available</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Featured Collection Section -->
    <div class="px-3 sm:px-4 py-8 flex flex-col items-center" id="featured">
        <div class="mb-12 text-center w-full">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-serif font-bold text-[#1a2332] dark:text-[#d4a574] mb-3">Featured Collection</h2>
            <div class="w-16 h-1 bg-gradient-to-r from-[#d4a574] to-transparent rounded mx-auto mb-4"></div>
            <p class="text-sm sm:text-base text-[#6b6b69] dark:text-[#b0a89f] mx-auto max-w-2xl">Hand-selected lighting pieces that embody elegance, quality, and timeless design. Perfect for creating the ambiance you deserve.</p>
        </div>

        <div class="w-full flex justify-center">
            <div class="grid gap-3 sm:gap-4 md:gap-6 mb-12" style="grid-template-columns: repeat(auto-fit, minmax(224px, 1fr)); max-width: 1440px;">
            @forelse ($products as $product)
                <div class="flex justify-center">
                    <div class="w-56">
                        <x-product-card :product="$product" />
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16">
                    <svg class="w-16 h-16 text-[#d4a574]/30 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-[#6b6b69] dark:text-[#b0a89f] text-lg">No products found. Check back soon for our latest collection!</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination (if needed) -->
        @if ($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="mt-12 flex justify-center">
                {{ $products->links() }}
            </div>
        @endif
            </div>
        </div>
    </div>

    <!-- Why Choose Luminos Section -->
    <div class="container mx-auto px-4 py-12 mb-12">
        <h3 class="text-3xl font-serif font-bold text-[#1a2332] dark:text-[#d4a574] mb-2 text-center">Why Choose Luminos?</h3>
        <div class="w-16 h-1 bg-gradient-to-r from-[#d4a574] to-transparent rounded mx-auto mb-12"></div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white dark:bg-[#2a3847] p-8 rounded-lg shadow-md hover:shadow-xl transition-shadow border-l-4 border-[#d4a574]">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-[#d4a574]/10 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-[#d4a574]" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11z"/>
                        </svg>
                    </div>
                    <h4 class="text-xl font-serif font-bold text-[#1a2332] dark:text-[#e8e3dd]">Premium Quality</h4>
                </div>
                <p class="text-[#6b6b69] dark:text-[#b0a89f]">Every fixture is carefully selected and inspected for superior craftsmanship and durability.</p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white dark:bg-[#2a3847] p-8 rounded-lg shadow-md hover:shadow-xl transition-shadow border-l-4 border-[#d4a574]">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-[#d4a574]/10 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-[#d4a574]" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm-2-13h4v6h-4z"/>
                        </svg>
                    </div>
                    <h4 class="text-xl font-serif font-bold text-[#1a2332] dark:text-[#e8e3dd]">Elegant Design</h4>
                </div>
                <p class="text-[#6b6b69] dark:text-[#b0a89f]">From classic to contemporary, our collection offers timeless designs that complement any interior style.</p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white dark:bg-[#2a3847] p-8 rounded-lg shadow-md hover:shadow-xl transition-shadow border-l-4 border-[#d4a574]">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-[#d4a574]/10 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-[#d4a574]" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                    <h4 class="text-xl font-serif font-bold text-[#1a2332] dark:text-[#e8e3dd]">Expert Support</h4>
                </div>
                <p class="text-[#6b6b69] dark:text-[#b0a89f]">Our lighting experts are here to help you find the perfect fixture for your space.</p>
            </div>
        </div>
    </div>

    <!-- Newsletter Section -->
    <div class="bg-gradient-to-r from-[#1a2332] to-[#243447] text-white py-12 mb-8">
        <div class="container mx-auto px-4">
            <div class="max-w-xl">
                <h3 class="text-2xl font-serif font-bold mb-2">Stay Updated</h3>
                <p class="text-[#b0a89f] mb-6">Subscribe to our newsletter for exclusive offers, new arrivals, and interior design inspiration.</p>
                <form action="#" class="flex gap-3">
                    <input type="email" placeholder="Enter your email" class="flex-1 px-4 py-3 bg-white text-[#1a2332] rounded-sm placeholder-[#b0a89f] focus:outline-none focus:ring-2 focus:ring-[#d4a574]">
                    <button type="submit" class="px-6 py-3 bg-[#d4a574] hover:bg-[#c29563] font-medium rounded-sm transition-colors uppercase text-sm tracking-wide">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
