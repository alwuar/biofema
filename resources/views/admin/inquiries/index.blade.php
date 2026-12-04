@php
    use App\Models\Inquiry;
    $tabs = ['pendientes' => 'Pendientes'] + collect(Inquiry::STATUSES)->map(fn ($s) => $s[0])->all() + ['todas' => 'Todas'];
    $countFor = fn ($key) => match ($key) {
        'pendientes' => ($counts['nueva'] ?? 0) + ($counts['en_proceso'] ?? 0),
        'todas' => $counts->sum(),
        default => $counts[$key] ?? 0,
    };
@endphp
<x-layouts.admin title="Preguntas y cotizaciones">
    <h1 class="font-display text-3xl font-bold">Preguntas y cotizaciones</h1>
    <p class="mt-1 mb-5 text-sm text-muted-2">Mensajes que dejan los clientes desde la tienda. También llegan al correo de pedidos.</p>

    <div class="mb-4 flex flex-wrap items-center gap-2">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('admin.inquiries.index', ['estado' => $key]) }}" @class([
                'rounded-full px-4 py-2 text-sm font-semibold',
                'bg-bio-green-700 text-white' => $status === $key,
                'bg-white border border-line hover:border-bio-green' => $status !== $key,
            ])>{{ $label }} <span class="opacity-70">{{ $countFor($key) }}</span></a>
        @endforeach
        <form class="ml-auto" method="GET">
            <input type="hidden" name="estado" value="{{ $status }}">
            <input class="input w-64" name="q" value="{{ $search }}" placeholder="Buscar nombre, correo o texto" aria-label="Buscar">
        </form>
    </div>

    <section class="card divide-y divide-[#eef3ec]">
        @forelse ($inquiries as $inquiry)
            <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="flex flex-wrap items-start gap-x-4 gap-y-1 p-4 hover:bg-paper">
                <span class="w-28 shrink-0"><span class="inline-block rounded-full px-2.5 py-1 text-xs font-semibold {{ $inquiry->statusBadge() }}">{{ $inquiry->statusLabel() }}</span></span>
                <span class="min-w-0 flex-1">
                    <span class="flex flex-wrap items-center gap-2">
                        <span @class(['font-semibold', 'font-bold' => $inquiry->status === 'nueva'])>{{ $inquiry->name }}</span>
                        @if ($inquiry->company)<span class="text-sm text-muted-2">· {{ $inquiry->company }}</span>@endif
                        <span @class(['rounded-md px-2 py-0.5 text-xs font-semibold', 'bg-[#f1f6dc] text-bio-green-700' => $inquiry->type === 'cotizacion', 'bg-paper text-muted' => $inquiry->type !== 'cotizacion'])>{{ $inquiry->typeLabel() }}</span>
                    </span>
                    <span class="mt-0.5 block truncate text-sm text-muted">{{ $inquiry->message }}</span>
                </span>
                <span class="text-sm text-muted-2">{{ $inquiry->created_at->diffForHumans() }}</span>
            </a>
        @empty
            <p class="p-8 text-center text-muted-2">No hay mensajes aquí.</p>
        @endforelse
    </section>
    <div class="mt-4">{{ $inquiries->links() }}</div>
</x-layouts.admin>
