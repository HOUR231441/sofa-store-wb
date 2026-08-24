<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'orderCount' => Order::count(),
            'pendingOrderCount' => Order::where('status', 'pending')->count(),
            'salesTotal' => Order::where('status', '!=', 'cancelled')->sum('subtotal'),
            'inquiryCount' => Inquiry::count(),
            'customerCount' => User::count(),
            'newInquiryCount' => Inquiry::where('status', 'new')->count(),
            'recentOrders' => Order::latest()->take(5)->get(),
            'recentInquiries' => Inquiry::latest()->take(5)->get(),
            'recentProducts' => Product::latest()->take(5)->get(),
        ]);
    }
}
