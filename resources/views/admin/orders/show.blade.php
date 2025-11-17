<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order #') }}{{ $order->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Order Information</h3>

                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-gray-600 text-sm">Order ID</p>
                            <p class="font-semibold">#{{ $order->id }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Date</p>
                            <p class="font-semibold">{{ $order->created_at->format('M d, Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Customer</p>
                            <p class="font-semibold">{{ $order->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Email</p>
                            <p class="font-semibold">{{ $order->user->email }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Total Price</p>
                            <p class="font-semibold text-lg text-green-600">₱{{ number_format($order->total_price, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Current Status</p>
                            <p class="font-semibold">{{ ucfirst($order->status) }}</p>
                        </div>
                    </div>

                    <hr class="my-6">

                    <h3 class="text-lg font-semibold mb-4">Shipping Information</h3>
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-gray-600 text-sm">Name</p>
                            <p class="font-semibold">{{ $order->shipping_name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Phone</p>
                            <p class="font-semibold">{{ $order->shipping_phone }}</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-gray-600 text-sm">Address</p>
                            <p class="font-semibold">{{ $order->shipping_address }}, {{ $order->shipping_city }}</p>
                        </div>
                    </div>

                    <hr class="my-6">

                    <h3 class="text-lg font-semibold mb-4">Update Order Status</h3>
                    <div class="flex gap-4 items-end">
                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="flex gap-4 items-end flex-1">
                            @csrf
                            @method('PATCH')
                            
                            <div class="flex-1">
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select id="status" name="status" class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="pending" @selected($order->status === 'pending')>Pending</option>
                                    <option value="processing" @selected($order->status === 'processing')>Processing</option>
                                    <option value="shipped" @selected($order->status === 'shipped')>Shipped</option>
                                    <option value="completed" @selected($order->status === 'completed')>Completed</option>
                                    <option value="cancelled" @selected($order->status === 'cancelled')>Cancelled</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                Update Status
                            </button>
                        </form>

                        @if($order->status !== 'cancelled' && $order->status !== 'completed' && $order->status !== 'shipped')
                        <form action="{{ route('orders.cancel', $order) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" onclick="return confirm('⚠️ WARNING: You are about to cancel Order #{{ $order->id }}.\n\nThis action cannot be undone. Are you sure you want to proceed?')" class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition-all duration-300 shadow-lg hover:shadow-2xl hover:scale-105 active:scale-95 transform cursor-pointer">
                                Cancel Order
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Order Items</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="py-2 px-4 border-b text-left">Product Name</th>
                                    <th class="py-2 px-4 border-b text-left">Quantity</th>
                                    <th class="py-2 px-4 border-b text-left">Price</th>
                                    <th class="py-2 px-4 border-b text-left">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->products as $product)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-2 px-4 border-b">{{ $product->name }}</td>
                                        <td class="py-2 px-4 border-b">{{ $product->pivot->quantity }}</td>
                                        <td class="py-2 px-4 border-b">₱{{ number_format($product->pivot->price, 2) }}</td>
                                        <td class="py-2 px-4 border-b">₱{{ number_format($product->pivot->quantity * $product->pivot->price, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 text-right">
                        <p class="text-lg font-semibold">Total: <span class="text-green-600">₱{{ number_format($order->total_price, 2) }}</span></p>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('admin.orders.index') }}" class="inline-block px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                            Back to Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
