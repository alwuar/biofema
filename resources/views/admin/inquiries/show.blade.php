@php use App\Models\Inquiry; @endphp
<x-layouts.admin :title="$inquiry->typeLabel().' de '.$inquiry->name">
    <a href="{{ route('admin.inquiries.index') }}" class="text-sm text-muted-2 hover:text-ink">← Preguntas y cotizaciones</a>
    <div class="mt-2 mb-6 flex flex-wrap items-center gap-3">
        <h1 class="font-display text-3xl font-bold">{{ $inquiry->name }}</h1>
        <span class="rounded-full px-3 py-1 text-sm font-semibold {{ $inquiry->statusBadge() }}">{{ $inquiry->statusLabel() }}</span>
        <span class="text-sm text-muted-2">{{ $inquiry->typeLabel() }} · {{ $inquiry->created_at->format('d/m/Y H:i') }}</span>
    </div>

    <div class="flex flex-wrap items-start gap-6">
        <div class="flex min-w-0 flex-[999_1_520px] flex-col gap-6">
            <section class="card p-6">
                <p class="text-[17px] leading-relaxed whitespace-pre-line">{{ $inquiry->message }}</p>
                @if ($inquiry->type === 'cotizacion')
                    <dl class="mt-5 grid gap-3 rounded-xl bg-[#f1f6dc] p-4 text-sm sm:grid-cols-3">
                        <div><dt class="text-muted-2">Producto</dt><dd class="font-semibold">{{ $inquiry->product?->name ?? 'Varios / no especificó' }}</dd></div>
                        <div><dt class="text-muted-2">Cajas aprox.</dt><dd class="font-semibold">{{ $inquiry->boxes ?? '—' }}</dd></div>
                        <div><dt class="text-muted-2">Destino</dt><dd class="font-semibold">{{ $inquiry->destination ?: '—' }}</dd></div>
                    </dl>
                @endif
            </section>

            @if ($inquiry->reply)
                <section class="card border-bio-green p-6">
                    <p class="text-sm text-muted-2">Respondido el {{ $inquiry->replied_at?->format('d/m/Y H:i') }}</p>
                    <p class="mt-2 leading-relaxed whitespace-pre-line">{{ $inquiry->reply }}</p>
                </section>
            @endif

            <form method="POST" action="{{ route('admin.inquiries.reply', $inquiry) }}" class="card flex flex-col gap-4 p-6">
                @csrf
                <h2 class="font-display text-xl font-bold">{{ $inquiry->reply ? 'Enviar otra respuesta' : 'Responder por correo' }}</h2>
                <label class="field">Mensaje para {{ $inquiry->email }}
                    <textarea class="input" name="reply" rows="6" placeholder="Hola {{ $inquiry->name }}, gracias por escribirnos…">{{ old('reply') }}</textarea>
                    @error('reply')<span class="error">{{ $message }}</span>@enderror
                </label>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-muted-2">Al enviar, el mensaje se marca como «Respondida».</p>
                    <button class="btn-primary rounded-full px-6">Enviar respuesta</button>
                </div>
            </form>
        </div>

        <aside class="flex min-w-0 flex-[1_1_300px] flex-col gap-6">
            <section class="card p-6 text-sm leading-relaxed">
                <h2 class="mb-2 font-display text-lg font-bold">Contacto</h2>
                <p><b>{{ $inquiry->name }}</b>@if ($inquiry->company)<br>{{ $inquiry->company }}@endif</p>
                <p class="mt-1"><a href="mailto:{{ $inquiry->email }}" class="text-bio-green-600 underline">{{ $inquiry->email }}</a></p>
                @if ($inquiry->phone)<p><a href="tel:{{ $inquiry->phone }}" class="text-bio-green-600 underline">{{ $inquiry->phone }}</a></p>@endif
                @if ($wa = $inquiry->whatsappUrl())
                    <a href="{{ $wa }}" target="_blank" class="btn-outline mt-3 w-full rounded-full">Escribir por WhatsApp</a>
                @endif
            </section>

            <form method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}" class="card flex flex-col gap-4 p-6">
                @csrf @method('PUT')
                <label class="field">Estado
                    <select class="input" name="status">
                        @foreach (Inquiry::STATUSES as $value => [$label])<option value="{{ $value }}" @selected($inquiry->status === $value)>{{ $label }}</option>@endforeach
                    </select>
                </label>
                <label class="field">Notas internas<textarea class="input" name="admin_notes" rows="4" placeholder="Solo las ve el equipo">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea></label>
                <button class="btn-outline rounded-full">Guardar</button>
            </form>
        </aside>
    </div>
</x-layouts.admin>
