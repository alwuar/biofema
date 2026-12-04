<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('estado');
        $search = trim((string) $request->query('q'));

        $orders = Order::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('number', 'like', "%{$search}%")
                ->orWhere('business_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->latest()->with('items')->paginate(20)->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'status' => $status,
            'search' => $search,
            'statuses' => OrderStatus::cases(),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load('items'),
            'statuses' => OrderStatus::cases(),
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'payment_status' => ['required', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
            'shipping' => ['nullable', 'numeric', 'min:0'],
            'carrier' => ['nullable', 'string', 'max:120'],
            'tracking_number' => ['nullable', 'string', 'max:120'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
            'cancel_reason' => ['required_if:status,cancelado', 'nullable', 'string', 'max:255'],
        ], [], ['cancel_reason' => 'motivo de cancelación']);

        $wasCancelled = $order->status === OrderStatus::Cancelado;
        $order->fill($data);

        // Al poner la cotización del flete, el pedido pasa de "Cotizar flete" a "Nuevo" para confirmarlo.
        if ($order->status === OrderStatus::CotizarFlete && ($data['shipping'] ?? null) !== null && $order->isDirty('shipping')) {
            $order->status = OrderStatus::Nuevo;
        }

        $order->recalculateTotal();
        $order->save();

        // Si se cancela, regresa el stock.
        if (! $wasCancelled && $order->status === OrderStatus::Cancelado) {
            foreach ($order->items as $item) {
                $item->product?->increment('stock', $item->quantity);
            }
        }

        return redirect()->route('admin.orders.show', $order)->with('status', 'Pedido actualizado.');
    }
}
