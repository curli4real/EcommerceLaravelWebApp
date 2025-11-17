<x-app-layout>
    <x-slot name="header">
        <h2 class="font-serif text-3xl font-bold text-[#1a2332] dark:text-[#d4a574] leading-tight">
            {{ __('Checkout') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-[#2a3847] overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-6 text-[#1a2332] dark:text-[#e8e3dd] grid grid-cols-1 md:grid-cols-2 gap-8">

                    <div>
                        <h3 class="text-2xl font-serif font-bold text-[#1a2332] dark:text-[#d4a574] mb-6">Shipping Information</h3>

                        @if ($errors->any())
                            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                                <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form" class="space-y-4">
                            @csrf
                            <div>
                                <x-input-label for="shipping_name" :value="__('Full Name')" class="text-[#1a2332] dark:text-[#e8e3dd]" />
                                <x-text-input id="shipping_name" class="block mt-1 w-full border-[#d4a574]/30 focus:border-[#d4a574] focus:ring-[#d4a574]" type="text" name="shipping_name" :value="old('shipping_name', auth()->user()->name)" required autofocus />
                            </div>

                            <div>
                                <x-input-label for="shipping_address" :value="__('Street Address')" class="text-[#1a2332] dark:text-[#e8e3dd]" />
                                <x-text-input id="shipping_address" class="block mt-1 w-full border-[#d4a574]/30 focus:border-[#d4a574] focus:ring-[#d4a574]" type="text" name="shipping_address" :value="old('shipping_address')" required />
                            </div>

                            <div>
                                <x-input-label for="shipping_city" :value="__('City')" class="text-[#1a2332] dark:text-[#e8e3dd]" />
                                <x-text-input id="shipping_city" class="block mt-1 w-full border-[#d4a574]/30 focus:border-[#d4a574] focus:ring-[#d4a574]" type="text" name="shipping_city" :value="old('shipping_city')" required />
                            </div>

                            <div>
                                <x-input-label for="shipping_phone" :value="__('Phone Number')" class="text-[#1a2332] dark:text-[#e8e3dd]" />
                                <x-text-input id="shipping_phone" class="block mt-1 w-full border-[#d4a574]/30 focus:border-[#d4a574] focus:ring-[#d4a574]" type="tel" name="shipping_phone" :value="old('shipping_phone')" required />
                            </div>
                        </form>
                    </div>

                    <div>
                        <h3 class="text-2xl font-serif font-bold text-[#1a2332] dark:text-[#d4a574] mb-6">Order Summary</h3>
                        <div class="bg-[#f5f3f0] dark:bg-[#1a2332] p-4 rounded-lg space-y-3 mb-6">
                            @foreach (\Cart::getContent() as $item)
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#6b6b69] dark:text-[#b0a89f]">{{ $item->name }} (x{{ $item->quantity }})</span>
                                    <span class="font-medium text-[#1a2332] dark:text-[#e8e3dd]">₱{{ number_format($item->price * $item->quantity, 2) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t-2 border-[#d4a574]/20 pt-4 mb-6">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-serif font-bold text-[#1a2332] dark:text-[#d4a574]">Total</span>
                                <span class="text-2xl font-bold text-[#d4a574]">₱{{ $cartTotal }}</span>
                            </div>
                        </div>

                        <div class="p-4 bg-[#f5f3f0] dark:bg-[#0f1419] border border-[#d4a574]/20 rounded-lg mb-6">
                            <p class="text-sm text-[#6b6b69] dark:text-[#b0a89f]">For this demo, we use "Cash on Delivery". No payment processing required.</p>
                        </div>

                        <div>
                            <button type="submit" form="checkout-form" class="w-full px-6 py-3 bg-[#d4a574] hover:bg-[#c29563] text-white font-serif font-bold rounded-lg transition-colors uppercase tracking-wide">
                                Place Order
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
