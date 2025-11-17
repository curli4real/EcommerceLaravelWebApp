<div class="bg-white dark:bg-[#2a3847] border-2 border-[#d4a574]/30 hover:border-[#d4a574] rounded-lg shadow-[0_2px_8px_rgba(0,0,0,0.08)] hover:shadow-[0_12px_24px_rgba(212,165,116,0.15)] transition-all overflow-hidden group h-full flex flex-col">
    <!-- Image Section -->
    <a href="#" class="block overflow-hidden flex-shrink-0">
        <div class="w-full bg-gradient-to-br from-[#1a2332] to-[#d4a574] flex items-center justify-center relative group-hover:scale-105 transition-transform duration-300 aspect-video">
            @php
                $imagePath = 'products/' . str_replace('products/', '', $product->image);
            @endphp
            @if ($product->image && file_exists(public_path($imagePath)))
                <img class="w-full h-full object-cover"
                    src="{{ asset($imagePath) }}"
                    alt="{{ $product->name }}"
                    loading="lazy">
            @else
                <!-- Placeholder with Luminos branding -->
                <div class="w-full h-full bg-gradient-to-br from-[#1a2332] to-[#2a3847] flex flex-col items-center justify-center p-4">
                    <svg class="w-12 sm:w-16 md:w-20 h-12 sm:h-16 md:h-20 text-[#d4a574] mb-2 sm:mb-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                    </svg>
                    <p class="text-[#d4a574] font-serif text-xs sm:text-sm font-semibold px-2 text-center">{{ $product->category->name ?? 'Product' }}</p>
                </div>
            @endif
        </div>
    </a>

    <!-- Content Section -->
    <div class="p-3 sm:p-4 md:p-5 flex flex-col flex-grow gap-3 text-center">
        <!-- Category -->
        <p class="text-xs font-medium text-[#d4a574] uppercase tracking-wider">{{ $product->category->name ?? 'Lighting' }}</p>
        
        <!-- Product Name -->
        <h3 class="text-sm sm:text-base font-serif font-semibold text-[#1a2332] dark:text-[#e8e3dd] leading-snug line-clamp-2 min-h-[2.5rem]">{{ $product->name }}</h3>
        
        <!-- Price and Stock -->
        <div class="flex flex-col items-center justify-center gap-1">
            <p class="text-base sm:text-lg font-bold text-[#d4a574]">₱{{ number_format($product->price, 2) }}</p>
            <p class="text-xs text-[#6b6b69] dark:text-[#b0a89f]">Stock: {{ $product->stock }}</p>
        </div>

        <!-- Add to Cart Button -->
        <form class="mt-auto pt-2 add-to-cart-form" data-product-id="{{ $product->id }}">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <button type="submit" class="cart-btn w-full px-3 sm:px-4 py-2 bg-[#d4a574] hover:bg-[#c29563] text-white font-medium rounded-sm transition-colors uppercase text-xs tracking-wide relative">
                Add to Cart
            </button>
        </form>
    </div>
</div>

<style>
@keyframes flyToCart {
    0% {
        opacity: 1;
        transform: translate(0, 0) scale(1);
    }
    100% {
        opacity: 0;
        transform: translate(calc(100vw - var(--button-x)), calc(-100vh + var(--button-y))) scale(0.3);
    }
}

.flying-item {
    animation: flyToCart 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
    position: fixed;
    pointer-events: none;
    z-index: 50;
}

.cart-success-toast {
    position: fixed;
    top: 20px;
    right: 20px;
    background-color: #10b981;
    color: white;
    padding: 16px 24px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    z-index: 100;
    animation: slideIn 0.3s ease-out, slideOut 0.3s ease-in 2.7s;
}

.cart-count {
    transition: transform 0.2s ease-out !important;
}

@keyframes slideIn {
    from {
        transform: translateX(400px);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slideOut {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(400px);
        opacity: 0;
    }
}
</style>

<script>
document.querySelectorAll('.add-to-cart-form').forEach(form => {
    form.addEventListener('submit', function(event) {
        event.preventDefault();
        const button = this.querySelector('.cart-btn');
        const rect = button.getBoundingClientRect();
        const productId = this.dataset.productId;
        
        // Create a flying element
        const flyingElement = document.createElement('div');
        flyingElement.className = 'flying-item';
        flyingElement.innerHTML = '<svg class="w-8 h-8 text-[#d4a574]" fill="currentColor" viewBox="0 0 24 24"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-0.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l0.02-.12 0.9-1.63h7.45c0.75 0 1.41-.41 1.75-1.03l3.58-6.49c0.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-0.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s0.89 2 1.99 2 2-0.9 2-2-0.9-2-2-2z"/></svg>';
        flyingElement.style.setProperty('--button-x', window.innerWidth - rect.right + 'px');
        flyingElement.style.setProperty('--button-y', window.innerHeight - rect.top + 'px');
        flyingElement.style.left = rect.left + 'px';
        flyingElement.style.top = rect.top + 'px';
        document.body.appendChild(flyingElement);
        
        // Disable button during submission
        button.disabled = true;
        
        // Remove the flying element after animation completes
        setTimeout(() => {
            flyingElement.remove();
        }, 800);
        
        // Submit via AJAX after animation completes
        setTimeout(() => {
            const formData = new FormData(this);
            
            fetch('{{ route("cart.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update cart count in navigation
                    let cartBadge = document.querySelector('.cart-count');
                    if (!cartBadge) {
                        // Find the cart link and create badge if it doesn't exist
                        const cartLink = Array.from(document.querySelectorAll('a')).find(a => a.href.includes('/cart'));
                        if (cartLink) {
                            cartBadge = document.createElement('span');
                            cartBadge.className = 'cart-count absolute top-0 right-0 bg-orange-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center';
                            cartLink.classList.add('relative');
                            cartLink.appendChild(cartBadge);
                        }
                    }
                    
                    // Update the badge with new count
                    if (cartBadge) {
                        cartBadge.textContent = data.cartCount;
                        // Add animation
                        cartBadge.style.transform = 'scale(1.2)';
                        setTimeout(() => {
                            cartBadge.style.transform = 'scale(1)';
                        }, 200);
                    }
                    
                    // Show success toast
                    const toast = document.createElement('div');
                    toast.className = 'cart-success-toast';
                    toast.textContent = 'Added to cart!';
                    document.body.appendChild(toast);
                    
                    // Remove toast after animation
                    setTimeout(() => {
                        toast.remove();
                    }, 3000);
                }
                
                // Reset button
                button.disabled = false;
            })
            .catch(error => {
                console.error('Error:', error);
                button.disabled = false;
            });
        }, 800);
    });
});
</script>