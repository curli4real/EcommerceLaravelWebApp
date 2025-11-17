<x-app-layout>
    @if(auth()->user()->is_admin)
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pending Orders') }}
        </h2>
    </x-slot>
    @endif

    @if(!auth()->user()->is_admin)
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-[#2a3847] overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-6 text-[#1a2332] dark:text-[#e8e3dd]">
                    <h3 class="text-2xl font-serif font-bold text-[#1a2332] dark:text-[#d4a574] mb-6">Your Orders</h3>
                    
                    @php $orders = \App\Models\Order::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get(); @endphp
                    
                    @if($orders->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full border border-gray-300 dark:border-[#d4a574]/30">
                                <thead class="bg-[#f5f3f0] dark:bg-[#1a2332]">
                                    <tr>
                                        <th class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30 text-left font-semibold text-[#1a2332] dark:text-[#d4a574]">Order ID</th>
                                        <th class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30 text-left font-semibold text-[#1a2332] dark:text-[#d4a574]">Total</th>
                                        <th class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30 text-left font-semibold text-[#1a2332] dark:text-[#d4a574]">Status</th>
                                        <th class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30 text-left font-semibold text-[#1a2332] dark:text-[#d4a574]">Date</th>
                                        <th class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30 text-left font-semibold text-[#1a2332] dark:text-[#d4a574]">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-[#243447] transition-colors">
                                            <td class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30 font-semibold text-[#d4a574]">#{{ $order->id }}</td>
                                            <td class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30">₱{{ number_format($order->total_price, 2) }}</td>
                                            <td class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30">
                                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                                                    @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                                    @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                                    @elseif($order->status === 'shipped') bg-purple-100 text-purple-800
                                                    @elseif($order->status === 'completed') bg-green-100 text-green-800
                                                    @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                                    @else bg-gray-100 text-gray-800
                                                    @endif">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30 text-sm text-[#6b6b69] dark:text-[#b0a89f]">{{ $order->created_at->format('M d, Y') }}</td>
                                            <td class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30">
                                                @if($order->canBeCancelled())
                                                    <form action="{{ route('orders.cancel', $order) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        <button type="submit" onclick="return confirm('⚠️ WARNING: You are about to cancel Order #{{ $order->id }}.\n\nThis action cannot be undone. Are you sure you want to proceed?')" class="inline-block px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition-all duration-300 shadow-md hover:shadow-lg hover:scale-105 active:scale-95 transform">
                                                            Cancel
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="inline-block px-4 py-2 bg-gray-200 text-gray-600 font-semibold rounded-lg">Not Available</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <p class="text-[#6b6b69] dark:text-[#b0a89f] mb-4">You haven't placed any orders yet.</p>
                            <a href="{{ route('shop.index') }}" class="inline-block px-6 py-3 bg-[#d4a574] hover:bg-[#c29563] text-white font-medium rounded-lg transition-colors">
                                Start Shopping
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Process Orders Section - Only for Admin Users -->
    @if(auth()->user()->is_admin)
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-[#2a3847] overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-6 text-[#1a2332] dark:text-[#e8e3dd]">
                    
                    @if($ordersToProcess->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full border border-gray-300 dark:border-[#d4a574]/30">
                                <thead class="bg-[#f5f3f0] dark:bg-[#1a2332]">
                                    <tr>
                                        <th class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30 text-left font-semibold text-[#1a2332] dark:text-[#d4a574]">Order ID</th>
                                        <th class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30 text-left font-semibold text-[#1a2332] dark:text-[#d4a574]">Customer</th>
                                        <th class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30 text-left font-semibold text-[#1a2332] dark:text-[#d4a574]">Total</th>
                                        <th class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30 text-left font-semibold text-[#1a2332] dark:text-[#d4a574]">Status</th>
                                        <th class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30 text-left font-semibold text-[#1a2332] dark:text-[#d4a574]">Date</th>
                                        <th class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30 text-left font-semibold text-[#1a2332] dark:text-[#d4a574]">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ordersToProcess as $order)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-[#243447] transition-colors">
                                            <td class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30 font-semibold text-[#d4a574]">#{{ $order->id }}</td>
                                            <td class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30">{{ $order->user->name }}</td>
                                            <td class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30">₱{{ number_format($order->total_price, 2) }}</td>
                                            <td class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30">
                                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                                                    @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                                    @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                                    @else bg-gray-100 text-gray-800
                                                    @endif">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30 text-sm text-[#6b6b69] dark:text-[#b0a89f]">{{ $order->created_at->format('M d, Y H:i') }}</td>
                                            <td class="py-3 px-4 border-b border-gray-300 dark:border-[#d4a574]/30">
                                                <a href="{{ route('admin.orders.show', $order) }}" class="inline-block px-3 py-1 bg-[#d4a574] hover:bg-[#c29563] text-white text-sm rounded transition-colors">
                                                    View & Update
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <p class="text-[#6b6b69] dark:text-[#b0a89f]">No orders to process at the moment.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</x-app-layout>
