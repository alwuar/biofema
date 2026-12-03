<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $weekStart = now()->startOfWeek();

        return view('admin.dashboard', [
            'sales' => (float) Order::query()->where('created_at', '>=', $weekStart)
                ->where('status', '!=', OrderStatus::Cancelado)->sum('total'),
            'newOrders' => Order::query()->where('status', OrderStatus::Nuevo)->count(),
            'freightPending' => Order::query()->where('status', OrderStatus::CotizarFlete)->count(),
            'lowStock' => Product::query()->where('is_active', true)->whereColumn('stock', '<=', 'low_stock_threshold')->get(),
            'orders' => Order::query()->latest()->take(8)->with('items')->get(),
            'banners' => Banner::query()->orderBy('sort_order')->take(4)->get(),
            'coupons' => Coupon::query()->latest()->take(4)->get(),
        ]);
    }
}
