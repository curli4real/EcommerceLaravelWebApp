<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Cancel an order (only for the owner or admin)
     */
    public function cancel(Order $order)
    {
        // Check if the authenticated user owns this order or is an admin
        if ($order->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403, 'Unauthorized action.');
        }

        // Check if the order can be cancelled
        if (!$order->canBeCancelled()) {
            return redirect()->back()->with('error', 'This order cannot be cancelled.');
        }

        // Cancel the order
        $order->status = 'cancelled';
        $order->save();

        $redirectRoute = auth()->user()->is_admin ? route('admin.orders.show', $order) : route('dashboard');
        return redirect($redirectRoute)->with('success', 'Order #' . $order->id . ' has been cancelled successfully.');
    }
}
