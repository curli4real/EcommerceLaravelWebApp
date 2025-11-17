<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <!-- Total Orders Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-gray-600 text-sm font-medium">Total Orders</h3>
                        <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $totalOrders }}</p>
                    </div>
                </div>

                <!-- Total Products Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-gray-600 text-sm font-medium">Total Products</h3>
                        <p class="text-3xl font-bold text-green-600 mt-2">{{ $totalProducts }}</p>
                    </div>
                </div>

                <!-- Total Customers Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-gray-600 text-sm font-medium">Total Customers</h3>
                        <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalCustomers }}</p>
                    </div>
                </div>

                <!-- Total Revenue Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-gray-600 text-sm font-medium">Total Revenue</h3>
                        <p class="text-3xl font-bold text-purple-600 mt-2">₱{{ number_format($totalRevenue, 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('admin.products.index') }}" class="inline-block px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Manage Products
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="inline-block px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            Manage Categories
                        </a>
                        <a href="{{ route('admin.orders.index') }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            View Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
