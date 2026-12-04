<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Mail\OrderPlaced;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Setting;
use App\Models\ShippingRate;
use App\Services\Shipping;
use App\Services\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function store(Request $request): RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.show')->withErrors(['cart' => 'Tu carrito está vacío.']);
        }

        $data = $request->validate([
            'business_name' => ['required', 'string', 'max:160'],
            'requester_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:160'],
            'delivery_method' => ['required', Rule::in(array_keys(Order::DELIVERY_METHODS))],
            'destination_state' => ['required_unless:delivery_method,planta', 'nullable', Rule::in(ShippingRate::STATES)],
            'destination_city' => ['required_unless:delivery_method,planta', 'nullable', 'string', 'max:120'],
            'destination_zip' => ['required_unless:delivery_method,planta', 'nullable', 'digits:5'],
            'address' => ['required_if:delivery_method,fletera_domicilio', 'nullable', 'string', 'max:255'],
            'requires_invoice' => ['required', 'boolean'],
            'rfc' => ['required_if:requires_invoice,1', 'nullable', 'string', 'regex:/^[A-ZÑ&]{3,4}\d{6}[A-Z0-9]{3}$/i'],
            'tax_name' => ['required_if:requires_invoice,1', 'nullable', 'string', 'max:255'],
            'tax_zip' => ['required_if:requires_invoice,1', 'nullable', 'digits:5'],
            'tax_regime' => ['required_if:requires_invoice,1', 'nullable', Rule::in(array_keys(Order::TAX_REGIMES))],
            'cfdi_use' => ['required_if:requires_invoice,1', 'nullable', Rule::in(array_keys(Order::CFDI_USES))],
            'invoice_email' => ['required_if:requires_invoice,1', 'nullable', 'email', 'max:160'],
            'payment_method' => ['required', Rule::in(array_keys(Order::PAYMENT_METHODS))],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [], [
            'business_name' => 'nombre o razón social',
            'requester_name' => 'nombre de quien solicita',
            'phone' => 'teléfono',
            'email' => 'correo',
            'destination_state' => 'estado',
            'destination_city' => 'ciudad destino',
            'destination_zip' => 'código postal',
            'address' => 'dirección',
            'rfc' => 'RFC',
            'tax_name' => 'razón social',
            'tax_zip' => 'código postal fiscal',
            'tax_regime' => 'régimen fiscal',
            'cfdi_use' => 'uso del CFDI',
            'invoice_email' => 'correo para la factura',
        ]);

        $lines = $this->cart->lines();
        $coupon = $this->cart->coupon();
        $subtotal = $this->cart->subtotal();
        $discount = $this->cart->discount();
        $freight = $data['delivery_method'] !== 'planta';
        if (! $freight) {
            $data['destination_state'] = null;
        }
        // Flete calculado por tarimas; si no hay tarifa para el destino queda «por cotizar».
        $quote = Shipping::quote($lines, $data['destination_state'] ?? null, $data['delivery_method']);

        if (! $data['requires_invoice']) {
            foreach (['rfc', 'tax_name', 'tax_zip', 'tax_regime', 'cfdi_use', 'invoice_email'] as $field) {
                $data[$field] = null;
            }
        } else {
            $data['rfc'] = strtoupper($data['rfc']);
        }

        $order = DB::transaction(function () use ($data, $lines, $coupon, $subtotal, $discount, $freight, $quote) {
            $order = Order::create([
                ...$data,
                'number' => Order::nextNumber(),
                'status' => $freight && $quote->price === null ? OrderStatus::CotizarFlete : OrderStatus::Nuevo,
                'payment_status' => 'pendiente',
                'coupon_code' => $coupon?->code,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping' => $quote->price,
                'pallets' => $quote->pallets,
                'total_weight_kg' => $quote->weight,
                'carrier' => $freight ? $quote->rate?->carrier : null,
                'total' => round($subtotal - $discount + (float) $quote->price, 2),
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line->product->id,
                    'sku' => $line->product->sku,
                    'name' => $line->product->name,
                    'unit_price' => $line->product->price,
                    'quantity' => $line->quantity,
                    'line_total' => $line->total,
                ]);
                $line->product->decrement('stock', min($line->quantity, $line->product->stock));
            }

            if ($coupon) {
                Coupon::query()->whereKey($coupon->id)->increment('used_count');
            }

            return $order;
        });

        $this->cart->clear();
        $this->notify($order);

        $request->session()->put('last_order', $order->number);

        return redirect()->route('checkout.thanks', $order->number);
    }

    public function thanks(Request $request, string $number): View
    {
        // Solo quien hizo el pedido en esta sesión puede ver su confirmación.
        abort_unless($request->session()->get('last_order') === $number, 404);

        $order = Order::query()->where('number', $number)->with('items')->firstOrFail();

        return view('store.thanks', ['order' => $order]);
    }

    private function notify(Order $order): void
    {
        try {
            $order->load('items');
            Mail::to($order->email)->send(new OrderPlaced($order, forCustomer: true));
            if ($adminEmail = Setting::get('orders_email')) {
                Mail::to($adminEmail)->send(new OrderPlaced($order, forCustomer: false));
            }
        } catch (\Throwable $e) {
            // El pedido ya está guardado: un fallo de correo no debe romper la compra.
            Log::warning('No se pudo enviar el correo del pedido '.$order->number.': '.$e->getMessage());
        }
    }
}
