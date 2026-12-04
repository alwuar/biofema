<x-layouts.admin title="Pedidos">
    <h1 class="mb-5 font-display text-3xl font-bold">Pedidos</h1>
    <form class="mb-5 flex flex-wrap gap-3" method="GET">
        <input class="input max-w-xs" name="q" value="{{ $search }}" placeholder="Buscar por número, cliente o correo" aria-label="Buscar">
        <select class="input max-w-56" name="estado" aria-label="Estado">
            <option value="">Todos los estados</option>
            @foreach ($statuses as $s)<option value="{{ $s->value }}" @selected($status === $s->value)>{{ $s->label() }}</option>@endforeach
        </select>
        <button class="btn-dark">Filtrar</button>
    </form>
    <section class="card p-5">
        @include('admin.orders._table', ['orders' => $orders])
        <div class="mt-4">{{ $orders->links() }}</div>
    </section>
</x-layouts.admin>
