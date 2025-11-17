<nav class="bg-white shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center">
                    <svg class="w-8 h-8 text-gray-800" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm0-13c-2.76 0-5 2.24-5 5s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5z"/>
                    </svg>
                </a>
            </div>

            <!-- Navigation Tabs -->
            <div class="hidden sm:flex items-center border-l border-gray-200">
                {{-- Show different links based on user role --}}
                @if(Auth::check() && Auth::user()->is_admin)
                    {{-- Admin Navigation --}}
                    <a href="{{ route('dashboard') }}" class="px-4 py-0 border-b-2 flex items-center text-sm font-medium {{ request()->routeIs('dashboard') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-600 hover:text-gray-900' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-0 border-b-2 flex items-center text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-600 hover:text-gray-900' }}">
                        Admin Dashboard
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="px-4 py-0 border-b-2 flex items-center text-sm font-medium {{ request()->routeIs('admin.products.*') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-600 hover:text-gray-900' }}">
                        Products
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="px-4 py-0 border-b-2 flex items-center text-sm font-medium {{ request()->routeIs('admin.categories.*') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-600 hover:text-gray-900' }}">
                        Categories
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="px-4 py-0 border-b-2 flex items-center text-sm font-medium {{ request()->routeIs('admin.orders.*') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-600 hover:text-gray-900' }}">
                        Manage Orders
                    </a>
                @else
                    {{-- Customer Navigation --}}
                    <a href="{{ route('shop.index') }}" class="px-4 py-0 border-b-2 flex items-center text-sm font-medium {{ request()->routeIs('shop.index') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-600 hover:text-gray-900' }}">
                        Shop
                    </a>
                    <a href="{{ route('cart.index') }}" class="px-4 py-0 border-b-2 flex items-center text-sm font-medium {{ request()->routeIs('cart.index') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-600 hover:text-gray-900' }} relative">
                        Cart
                        @php
                            $cartCount = \Cart::getContent()->count();
                        @endphp
                        @if($cartCount > 0)
                            <span class="cart-count ms-2 inline-block px-2 py-1 bg-orange-500 text-white text-xs font-bold rounded-full">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('dashboard') }}" class="px-4 py-0 border-b-2 flex items-center text-sm font-medium {{ request()->routeIs('dashboard') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-600 hover:text-gray-900' }}">
                        Your Orders
                    </a>
                @endif
            </div>

            <!-- User Menu -->
            <div class="flex items-center">
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900">
                        @auth
                            {{ Auth::user()->name }}
                        @endauth
                        <svg class="ms-2 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div x-show="open" @click.outside="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1" style="display: none;">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            {{ __('Profile') }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
