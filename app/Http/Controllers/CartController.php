<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingRate;
use App\Services\Cart;
use App\Services\Shipping;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function show(): View
    {
        $lines = $this->cart->lines();

        return view('store.cart', [
            'cart' => $this->cart,
            'lines' => $lines,
            'states' => ShippingRate::STATES,
            'shippingData' => Shipping::clientData($lines),
            'palletQuote' => Shipping::quote($lines, null, 'fletera_domicilio'),
            'deliveryMethods' => Order::DELIVERY_METHODS,
            'paymentMethods' => Order::PAYMENT_METHODS,
            'taxRegimes' => Order::TAX_REGIMES,
            'cfdiUses' => Order::CFDI_USES,
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);
        $data = $request->validate(['quantity' => ['nullable', 'integer', 'min:1', 'max:9999']]);
        $this->cart->add($product, (int) ($data['quantity'] ?? 1));

        return redirect()->route('cart.show')->with('status', "Agregaste {$product->name} al carrito.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:9999']]);
        $this->cart->update($product->id, (int) $data['quantity']);

        return redirect()->route('cart.show');
    }

    public function remove(Product $product): RedirectResponse
    {
        $this->cart->remove($product->id);

        return redirect()->route('cart.show');
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:40']]);

        if ($error = $this->cart->applyCoupon($data['code'])) {
            return redirect()->route('cart.show')->withErrors(['code' => $error])->withInput();
        }

        return redirect()->route('cart.show')->with('coupon_status', 'Cupón aplicado.');
    }

    public function removeCoupon(): RedirectResponse
    {
        $this->cart->removeCoupon();

        return redirect()->route('cart.show');
    }
}
