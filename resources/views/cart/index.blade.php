<x-guest-layout>
    <!-- Hero Section -->
    <div class="w-full bg-white border-b">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl py-8">
            <h1 class="text-3xl font-semibold text-gray-800 mb-2">Your Shopping Cart</h1>
        </div>
    </div>

    <!-- Main Content -->
    <div class="min-h-screen bg-gray-50 py-8 sm:py-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <!-- Messages -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            @php
                $cartItems = \Cart::getContent();
                $cartCount = count($cartItems);
            @endphp

            @if ($cartCount > 0)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2 space-y-4">
                        <div class="bg-white rounded-lg shadow overflow-hidden">
                            <table class="w-full">
                                <thead class="bg-gray-100 border-b">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Product</th>
                                        <th class="px-6 py-3 text-center text-sm font-medium text-gray-700">Quantity</th>
                                        <th class="px-6 py-3 text-right text-sm font-medium text-gray-700">Price</th>
                                        <th class="px-6 py-3 text-right text-sm font-medium text-gray-700">Subtotal</th>
                                        <th class="px-6 py-3 text-center text-sm font-medium text-gray-700">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach ($cartItems as $item)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 text-sm text-gray-900">{{ $item->name }}</td>
                                            <td class="px-6 py-4 text-center text-sm text-gray-700">{{ $item->quantity }}</td>
                                            <td class="px-6 py-4 text-right text-sm text-gray-900">₱{{ number_format($item->price, 2) }}</td>
                                            <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900">₱{{ number_format($item->price * $item->quantity, 2) }}</td>
                                            <td class="px-6 py-4 text-center">
                                                <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium">Remove</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div>
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h3>
                            
                            @php
                                $subtotal = \Cart::getSubTotal();
                                $total = \Cart::getTotal();
                            @endphp

                            <div class="space-y-3 border-b pb-4 mb-4">
                                <div class="flex justify-between text-gray-700">
                                    <span>Subtotal:</span>
                                    <span>₱{{ number_format($subtotal, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-700">
                                    <span>Shipping:</span>
                                    <span class="text-green-600 font-medium">FREE</span>
                                </div>
                            </div>

                            <div class="flex justify-between items-center mb-6 text-lg">
                                <span class="font-semibold text-gray-900">Total:</span>
                                <span class="font-bold text-gray-900">₱{{ number_format($total, 2) }}</span>
                            </div>

                            <a href="{{ route('checkout.index') }}" class="w-full block text-center px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition mb-3">
                                Proceed to Checkout
                            </a>

                            <a href="{{ route('shop.index') }}" class="w-full block text-center px-4 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition mb-3">
                                Continue Shopping
                            </a>

                            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Clear your entire cart?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full px-4 py-3 border border-red-300 text-red-600 hover:bg-red-50 font-medium rounded-lg transition">
                                    Clear Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty Cart State -->
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    <h2 class="text-2xl font-semibold text-gray-900 mb-2">Your Cart is Empty</h2>
                    <p class="text-gray-600 mb-6">Explore our collection and find the perfect lighting fixtures.</p>
                    <a href="{{ route('shop.index') }}" class="inline-block px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
                        Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-guest-layout>
