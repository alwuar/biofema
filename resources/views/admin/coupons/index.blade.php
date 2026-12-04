<x-layouts.admin title="Cupones">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-display text-3xl font-bold">Cupones</h1>
        <a href="{{ route('admin.coupons.create') }}" class="btn-primary">+ Crear cupón</a>
    </div>
    <section class="card overflow-x-auto p-5">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="text-muted-2"><tr>
                <th class="px-2 py-2.5">Código</th><th class="px-2 py-2.5">Descuento</th><th class="px-2 py-2.5">Condición</th>
                <th class="px-2 py-2.5">Vigencia</th><th class="px-2 py-2.5">Usos</th><th class="px-2 py-2.5">Activo</th><th></th>
            </tr></thead>
            <tbody>
                @forelse ($coupons as $coupon)
                    <tr class="border-t border-[#eef3ec]">
                        <td class="px-2 py-3"><span class="rounded-md bg-[#f3f7e4] px-2 py-1 font-mono font-bold">{{ $coupon->code }}</span></td>
                        <td class="px-2 py-3 font-semibold">{{ $coupon->summary() }}</td>
                        <td class="px-2 py-3 text-muted">
                            {{ $coupon->min_subtotal ? 'Desde $'.number_format((float) $coupon->min_subtotal, 2) : '' }}
                            {{ $coupon->min_boxes ? 'Desde '.$coupon->min_boxes.' cajas' : '' }}
                            {{ ! $coupon->min_subtotal && ! $coupon->min_boxes ? 'Sin mínimo' : '' }}
                        </td>
                        <td class="px-2 py-3 text-muted">{{ $coupon->expires_at ? 'Hasta '.$coupon->expires_at->format('d/m/Y') : 'Sin vencimiento' }}</td>
                        <td class="px-2 py-3">{{ $coupon->used_count }}{{ $coupon->max_uses ? ' / '.$coupon->max_uses : '' }}</td>
                        <td class="px-2 py-3">{{ $coupon->is_active ? 'Sí' : 'No' }}</td>
                        <td class="px-2 py-3 text-right"><a href="{{ route('admin.coupons.edit', $coupon) }}" class="font-semibold text-bio-green-600 hover:underline">Editar</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-2 py-6 text-center text-muted-2">Aún no hay cupones.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-layouts.admin>
