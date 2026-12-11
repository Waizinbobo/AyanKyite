<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use App\Models\Menu;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index()
    {
        $orders = Order::with(['user', 'orderDetails.menu'])->latest('date')->get();

        return response()->json([
            'success' => true,
            'orders' => $orders
        ]);
    }

    /**
     * Store a newly created order.
     */
    public function store(Request $request)
    {
        try {
            // Log the incoming request
            Log::info('Order creation request received', [
                'request_data' => $request->all(),
                'headers' => $request->headers->all()
            ]);

            $request->validate([
                'user_id' => 'required|exists:users,id',
                'items' => 'required|array|min:1',
                'items.*.menu_id' => 'required|exists:menus,id',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.price' => 'required|numeric|min:0',
                'items.*.notes' => 'nullable|string',
                'notes' => 'nullable|string',
            ]);

            // Calculate total
            $total = 0;
            foreach ($request->items as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            // Create order
            $order = Order::create([
                'user_id' => $request->user_id,
                'total' => $total,
                'date' => now(),
                'notes' => $request->notes ?? null,
            ]);

            // Create order details
            foreach ($request->items as $item) {
                OrderDetail::create([
                    'order_id' => $order->order_id,
                    'menu_id' => $item['menu_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            // Log successful order creation
            Log::info('Order created successfully', [
                'order_id' => $order->order_id,
                'user_id' => $order->user_id,
                'total' => $order->total,
                'items_count' => count($request->items)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'order' => $order->load('orderDetails.menu')
            ]);

        } catch (\Exception $e) {
            Log::error('Order creation failed', [
                'error' => $e->getMessage(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $order->load(['user', 'orderDetails.menu']);

        return response()->json([
            'success' => true,
            'order' => $order
        ]);
    }

    /**
     * Get orders for a specific user.
     */
    public function getUserOrders($userId)
    {
        $orders = Order::with(['orderDetails.menu'])
            ->where('user_id', $userId)
            ->latest('date')
            ->get();

        return response()->json([
            'success' => true,
            'orders' => $orders
        ]);
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, $orderId)
    {
        try {
            $request->validate([
                'status' => 'required|in:pending,confirmed,shipped,delivered,cancelled'
            ]);

            $order = Order::findOrFail($orderId);
            $order->update(['status' => $request->status]);

            Log::info('Order status updated', [
                'order_id' => $orderId,
                'new_status' => $request->status,
                'updated_by' => 'admin'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Order status updated successfully',
                'order' => $order->load(['user', 'orderDetails.menu'])
            ]);

        } catch (\Exception $e) {
            Log::error('Order status update failed', [
                'error' => $e->getMessage(),
                'order_id' => $orderId,
                'request_data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update order status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Confirm order.
     */
    public function confirmOrder($orderId)
    {
        return $this->updateStatus(new Request(['status' => 'confirmed']), $orderId);
    }

    /**
     * Cancel order.
     */
    public function cancelOrder($orderId)
    {
        return $this->updateStatus(new Request(['status' => 'cancelled']), $orderId);
    }
}
