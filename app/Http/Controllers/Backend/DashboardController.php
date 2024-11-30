<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{


    public function index()
    {
        $total_customers = User::where('role', 'user')->count();
        $total_products = Product::count();
        $total_orders = Order::whereNot('status', 'new')->count();
        $totalSell = Payment::where('status', 'paid')->sum('amount');

        $data = [
            'total_customers' => $total_customers,
            'total_products' => $total_products,
            'total_orders' => $total_orders,
            'total_sell' => $totalSell,
        ];
        $orders = Order::whereNot('status', 'new')->with(['orderItems', 'user', 'payments'])->withSum('orderItems', 'quantity')->latest()->limit(10)->get();
        $topSellingProducts = Product::select('products.id', 'products.thumbnail', 'products.title', DB::raw('SUM(order_items.quantity) as total_sales'))
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->groupBy('products.id', 'products.title', 'products.thumbnail')
            ->orderBy('total_sales', 'DESC')
            ->take(10)->get();
        $customers =  User::where('role', 'user')->withSum(['payments' => function ($query) {
            $query->where('status', 'paid');
        }], 'amount')
            ->orderBy('payments_sum_amount', 'desc')
            ->take(7)->get();
        return view('backend.layouts.dashboard', compact('data', 'orders', 'topSellingProducts', 'customers'));
    }



    public function markAsRead($notificationId)
    {
        $notification = auth()->user()->notifications()->find($notificationId);
        if ($notification) {
            $notification->markAsRead();
        }

        return response()->json(['status' => 'success']);
    }

    // New method to mark all notifications as read
    public function markAllAsRead()
    {
        $notifications = auth()->user()->unreadNotifications;

        // Mark all unread notifications as read
        foreach ($notifications as $notification) {
            $notification->markAsRead();
        }

        return response()->json(['status' => 'success']);
    }
}
