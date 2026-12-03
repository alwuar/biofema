<x-layouts.admin title="Productos">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-display text-3xl font-bold">Productos e inventario</h1>
        <a href="{{ route('admin.products.create') }}" class="btn-primary">+ Nuevo producto</a>
    </div>
    <section class="card overflow-x-auto p-5">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="text-muted-2"><tr>
                <th class="px-2 py-2.5">SKU</th><th class="px-2 py-2.5">Producto</th><th class="px-2 py-2.5">Marca</th>
                <th class="px-2 py-2.5">Precio / caja</th><th class="px-2 py-2.5">Stock</th><th class="px-2 py-2.5">Visible</th><th></th>
            </tr></thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="border-t border-[#eef3ec]">
                        <td class="px-2 py-3 font-mono">{{ $product->sku }}</td>
                        <td class="px-2 py-3 font-semibold">{{ $product->name }}</td>
                        <td class="px-2 py-3">{{ $product->brandName() }}</td>
                        <td class="px-2 py-3">${{ number_format((float) $product->price, 2) }}</td>
                        <td class="px-2 py-3"><span @class(['font-semibold', 'text-bio-red-700' => $product->isLowStock()])>{{ $product->stock }} cajas</span></td>
                        <td class="px-2 py-3">{{ $product->is_active ? 'Sí' : 'No' }}</td>
                        <td class="px-2 py-3 text-right"><a href="{{ route('admin.products.edit', $product) }}" class="font-semibold text-bio-green-600 hover:underline">Editar</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-2 py-6 text-center text-muted-2">Aún no hay productos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-layouts.admin>
