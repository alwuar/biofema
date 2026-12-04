@php
    use App\Support\AboutPage;
    $group = [
        'Portada' => ['about_title', 'about_text', 'about_hero_image'],
        'Historia' => ['about_history_title', 'about_history_text', 'about_history_image'],
        'Misión y visión' => ['about_mission', 'about_vision'],
        'Planta' => ['about_plant_title', 'about_plant_text', 'about_plant_image'],
        'Invitación final' => ['about_cta_title', 'about_cta_text'],
    ];
@endphp
<x-layouts.admin title="Página Nosotros">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="font-display text-3xl font-bold">Página Nosotros</h1>
            <p class="text-sm text-muted-2">Todo lo que ves en <a href="{{ route('about') }}" target="_blank" class="text-bio-green-600 underline">/nosotros</a> se cambia aquí. Los textos iniciales son de ejemplo: reemplázalos con la información real.</p>
        </div>
        <a href="{{ route('about') }}" target="_blank" class="btn-outline rounded-full">Ver página ↗</a>
    </div>

    @if ($errors->any())
        <p class="mb-5 rounded-xl bg-[#fbe9e6] px-4 py-3 text-sm text-bio-red-700">Revisa los campos marcados.</p>
    @endif

    <form method="POST" action="{{ route('admin.about.update') }}" enctype="multipart/form-data" class="flex max-w-4xl flex-col gap-6">
        @csrf @method('PUT')

        @foreach ($group as $title => $keys)
            <section class="card grid gap-5 p-6">
                <h2 class="font-display text-xl font-bold">{{ $title }}</h2>
                @foreach ($keys as $key)
                    @if (isset(AboutPage::IMAGES[$key]))
                        <div class="field">
                            {{ AboutPage::IMAGES[$key] }} <span class="font-normal text-muted-2">(opcional; si no subes una, se usan las mascotas o el logo)</span>
                            <div class="flex flex-wrap items-center gap-4">
                                @if ($img = AboutPage::image($key))
                                    <img src="{{ $img }}" alt="" class="h-20 w-28 rounded-lg object-cover">
                                    <label class="flex items-center gap-2 font-normal"><input type="checkbox" name="{{ $key }}_remove" value="1" class="accent-bio-red"> Quitar foto</label>
                                @endif
                                <input class="input max-w-sm" type="file" name="{{ $key }}" accept="image/*">
                            </div>
                            @error($key)<span class="error">{{ $message }}</span>@enderror
                        </div>
                    @else
                        @php([$label, $type] = AboutPage::TEXTS[$key])
                        <label class="field">{{ $label }}
                            @if ($type === 'textarea')
                                <textarea class="input" name="{{ $key }}" rows="{{ str_contains($key, 'history') || str_contains($key, 'plant') ? 7 : 3 }}">{{ old($key, AboutPage::text($key)) }}</textarea>
                            @else
                                <input class="input" name="{{ $key }}" value="{{ old($key, AboutPage::text($key)) }}">
                            @endif
                            @error($key)<span class="error">{{ $message }}</span>@enderror
                        </label>
                    @endif
                @endforeach
                @if (in_array('about_history_text', $keys) || in_array('about_plant_text', $keys))
                    <p class="-mt-2 text-xs text-muted-2">Deja una línea en blanco para separar párrafos.</p>
                @endif
            </section>
        @endforeach

        @foreach (AboutPage::LISTS as $key => [$title, $rows, $fields])
            @php($items = old($key, \App\Models\Setting::list($key)))
            <section class="card p-6">
                <h2 class="font-display text-xl font-bold">{{ $title }}</h2>
                <p class="mt-1 mb-4 text-sm text-muted-2">Hasta {{ $rows }} renglones. Los renglones vacíos no se muestran.</p>
                <div class="flex flex-col gap-3">
                    @for ($i = 0; $i < $rows; $i++)
                        <div class="grid gap-3 rounded-xl bg-paper p-3 {{ count($fields) === 3 ? 'sm:grid-cols-[90px_1fr_2fr]' : 'sm:grid-cols-[1fr_2fr]' }}">
                            @foreach ($fields as $field => $label)
                                <label class="field text-xs">{{ $label }}
                                    <input class="input" name="{{ $key }}[{{ $i }}][{{ $field }}]" value="{{ $items[$i][$field] ?? '' }}">
                                </label>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </section>
        @endforeach

        <div class="sticky bottom-4 flex justify-end">
            <button class="btn-primary rounded-full px-8 shadow-lg">Guardar cambios</button>
        </div>
    </form>
</x-layouts.admin>
