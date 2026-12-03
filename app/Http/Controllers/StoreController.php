<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function home(): View
    {
        return view('store.home', [
            'banners' => Banner::query()->live()->get(),
            'coupons' => Coupon::query()->live()->where('show_on_home', true)->orderBy('id')->take(3)->get(),
            'products' => Product::query()->active()->get(),
        ]);
    }
}
