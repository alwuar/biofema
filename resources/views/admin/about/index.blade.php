@php use App\Support\AboutPage; @endphp
<x-layouts.admin title="Página Nosotros">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="font-display text-3xl font-bold">Página Nosotros</h1>
            <p class="max-w-2xl text-sm text-muted-2">La página está dividida en secciones. Entra a la que quieras cambiar, guarda y listo. Los textos iniciales son de ejemplo: reemplázalos con la información real.</p>
        </div>
        <a href="{{ route('about') }}" target="_blank" class="btn-outline rounded-full">Ver página ↗</a>
    </div>

    <ol class="grid gap-4 md:grid-cols-2">
        @foreach ($sections as $key => $section)
            @php($visible = AboutPage::visible($key))
            <li>
                <a href="{{ route('admin.about.edit', $key) }}" class="card group flex h-full items-start gap-4 p-5 transition-colors hover:border-bio-green">
                    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-[#f1f6dc] font-display font-bold text-bio-green-700">{{ $loop->iteration }}</span>
                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-center gap-2">
                            <span class="font-display text-lg font-bold">{{ $section['title'] }}</span>
                            @unless ($visible)
                                <span class="rounded-full bg-gray-200 px-2 py-0.5 text-xs font-semibold text-gray-700">Oculta</span>
                            @endunless
                        </span>
                        <span class="mt-1 block text-sm text-muted">{{ $section['description'] }}</span>
                        <span class="mt-2 block truncate text-sm text-muted-2">{{ AboutPage::preview($key) }}</span>
                    </span>
                    <span class="self-center font-semibold text-bio-green-600 group-hover:underline">Editar</span>
                </a>
            </li>
        @endforeach
    </ol>
</x-layouts.admin>
