<div class="overflow-x-auto">
    <table class="w-full min-w-[720px] text-left text-sm">
        <thead class="text-muted-2">
            <tr>
                <th class="px-2 py-2.5 font-semibold">Pedido</th>
                <th class="px-2 py-2.5 font-semibold">Fecha</th>
                <th class="px-2 py-2.5 font-semibold">Cliente</th>
                <th class="px-2 py-2.5 font-semibold">Cajas</th>
                <th class="px-2 py-2.5 font-semibold">Total</th>
                <th class="px-2 py-2.5 font-semibold">Entrega</th>
                <th class="px-2 py-2.5 font-semibold">Estado</th>
                <th class="px-2 py-2.5 font-semibold">Pago</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr class="border-t border-[#eef3ec] hover:bg-paper">
                    <td class="px-2 py-3"><a href="{{ route('admin.orders.show', $order) }}" class="font-mono font-bold text-bio-green-600 hover:underline">#{{ $order->number }}</a></td>
                    <td class="px-2 py-3 text-muted-2">{{ $order->created_at->format('d/m H:i') }}</td>
                    <td class="px-2 py-3">{{ $order->business_name }}</td>
                    <td class="px-2 py-3">{{ $order->boxes() }}</td>
                    <td class="px-2 py-3 font-semibold">${{ number_format((float) $order->total, 2) }}</td>
                    <td class="px-2 py-3 text-muted">{{ $order->usesFreight() ? 'Fletera' : 'Planta' }}</td>
                    <td class="px-2 py-3"><span class="inline-block rounded-full px-2.5 py-1 text-[13px] font-semibold {{ $order->status->badge() }}">{{ $order->status->label() }}</span></td>
                    <td class="px-2 py-3 text-muted">{{ \App\Models\Order::PAYMENT_STATUSES[$order->payment_status] ?? $order->payment_status }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-2 py-6 text-center text-muted-2">Todavía no hay pedidos.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
