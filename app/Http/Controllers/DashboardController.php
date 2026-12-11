<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Table;
use App\Models\TableReservation;
use App\Models\Message;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function getStats()
    {
        // Get today's date
        $today = Carbon::today();

        // Basic counts
        $totalUsers = User::count();
        $totalOrders = Order::count();
        $totalTables = Table::count();
        $totalReservations = TableReservation::count();
        $totalMessages = Message::count();

        // Revenue calculations
        $totalRevenue = Order::where('status', 'completed')->sum('total');
        $todayRevenue = Order::where('status', 'completed')
            ->whereDate('created_at', $today)
            ->sum('total');

        // Today's orders
        $todayOrders = Order::whereDate('created_at', $today)->count();

        // Recent orders with user info
        $recentOrders = Order::with('user')
            ->latest()
            ->limit(10)
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'customer_name' => $order->user ? $order->user->name : 'Guest',
                    'customer_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=50',
                    'items' => $order->orderDetails ? $order->orderDetails->count() : 0,
                    'total' => number_format($order->total) . ' mmk',
                    'status' => $order->status,
                    'date' => $order->created_at->format('Y-m-d H:i')
                ];
            });

        // Table status overview
        $tableStatus = [
            'total' => $totalTables,
            'available' => Table::where('status', 'available')->count(),
            'occupied' => Table::where('status', 'occupied')->count(),
            'reserved' => Table::where('status', 'reserved')->count()
        ];

        // Recent reservations
        $recentReservations = TableReservation::with(['user', 'table'])
            ->latest()
            ->limit(5)
            ->get()
            ->map(function ($reservation) {
                return [
                    'id' => $reservation->id,
                    'customer_name' => $reservation->name,
                    'table_name' => $reservation->table ? $reservation->table->name : 'Unknown',
                    'guests' => $reservation->guests,
                    'date' => $reservation->reservation_date,
                    'time' => $reservation->reservation_time,
                    'status' => $reservation->status
                ];
            });

        // Recent messages
        $recentMessages = Message::latest()
            ->limit(5)
            ->get()
            ->map(function ($message) {
                return [
                    'id' => $message->id,
                    'name' => $message->name,
                    'email' => $message->email,
                    'subject' => $message->subject,
                    'status' => $message->status ? 'Read' : 'Unread',
                    'date' => $message->created_at->format('Y-m-d H:i')
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => [
                    'total_users' => $totalUsers,
                    'total_orders' => $totalOrders,
                    'total_tables' => $totalTables,
                    'total_reservations' => $totalReservations,
                    'total_messages' => $totalMessages,
                    'total_revenue' => number_format($totalRevenue) . ' mmk',
                    'today_revenue' => number_format($todayRevenue) . ' mmk',
                    'today_orders' => $todayOrders
                ],
                'recent_orders' => $recentOrders,
                'table_status' => $tableStatus,
                'recent_reservations' => $recentReservations,
                'recent_messages' => $recentMessages
            ]
        ]);
    }
}
