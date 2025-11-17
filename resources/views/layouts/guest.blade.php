<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        {!! NoCaptcha::renderJs() !!}
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <nav x-data="{ open: false }" class="bg-white dark:bg-[#2a3847] border-b border-gray-100 dark:border-[#1a2332] sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="shrink-0 flex items-center">
                            <a href="{{ route('dashboard') }}">
                                <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-[#d4a574]" />
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center gap-6">
                        <a href="{{ route('shop.index') }}" class="text-sm font-medium text-gray-600 dark:text-[#e8e3dd] hover:text-[#d4a574] dark:hover:text-[#d4a574] transition-colors">Shop</a>

                        <a href="{{ route('cart.index') }}" class="text-sm font-medium text-gray-600 dark:text-[#e8e3dd] hover:text-[#d4a574] dark:hover:text-[#d4a574] transition-colors relative">
                            Cart
                            @if (\Cart::getTotalQuantity() > 0)
                                <span class="absolute -top-2 -right-2 bg-[#d4a574] text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">{{ \Cart::getTotalQuantity() }}</span>
                            @endif
                        </a>

                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-gray-600 dark:text-[#e8e3dd] hover:text-[#d4a574] dark:hover:text-[#d4a574] transition-colors">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 dark:text-[#e8e3dd] hover:text-[#d4a574] dark:hover:text-[#d4a574] transition-colors">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="text-sm font-medium text-gray-600 dark:text-[#e8e3dd] hover:text-[#d4a574] dark:hover:text-[#d4a574] transition-colors">Register</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Full-width slot for pages like shop and cart -->
        @if (request()->routeIs('shop.index') || request()->routeIs('cart.index'))
            {{ $slot }}
        @else
            <!-- Centered layout for auth pages -->
            <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-[#0f1419]">
                <div>
                    <a href="/">
                        <x-application-logo class="w-20 h-20 fill-current text-gray-500 dark:text-[#d4a574]" />
                    </a>
                </div>

                <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white dark:bg-[#2a3847] shadow-md overflow-hidden sm:rounded-lg border dark:border-[#3a4a5a]">
                    {{ $slot }}
                </div>
            </div>
        @endif
    </body>
</html>
