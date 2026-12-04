@php
    use App\Models\Setting;
    use App\Support\AboutPage;
    $keys = array_keys(AboutPage::SECTIONS);
    $pos = array_search($section, $keys);
    $prev = $keys[$pos - 1] ?? null;
    $next = $keys[$pos + 1] ?? null;
    if (isset($config['list'])) {
        [$listKey, $max, $fields] = $config['list'];
        $rows = old('rows', Setting::list($listKey));
    }
@endphp
<x-layouts.admin :title="$config['title'].' · Nosotros'">
    <a href="{{ route('admin.about.index') }}" class="text-sm text-muted-2 hover:text-ink">← Página Nosotros</a>
    <div class="mt-2 mb-6">
        <p class="text-sm text-muted-2">Sección {{ $pos + 1 }} de {{ count($keys) }}</p>
        <h1 class="font-display text-3xl font-bold">{{ $config['title'] }}</h1>
        <p class="mt-1 max-w-2xl text-sm text-muted">{{ $config['description'] }}</p>
    </div>

    @if ($errors->any())
        <p class="mb-5 max-w-3xl rounded-xl bg-[#fbe9e6] px-4 py-3 text-sm text-bio-red-700">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('admin.about.update', $section) }}" enctype="multipart/form-data" class="card flex max-w-3xl flex-col gap-5 p-6">
        @csrf @method('PUT')

        @if ($config['toggle'] ?? false)
            <label class="flex items-center gap-3 rounded-xl bg-paper p-4 text-sm font-semibold">
                <input type="hidden" name="visible" value="0">
                <input type="checkbox" name="visible" value="1" class="size-5 accent-bio-green" @checked(old('visible', AboutPage::visible($section)))>
                Mostrar esta sección en la página
            </label>
        @endif

        @foreach ($config['texts'] ?? [] as $key => $field)
            <label class="field">{{ $field[0] }}
                @if ($field[1] === 'textarea')
                    <textarea class="input" name="{{ $key }}" rows="{{ isset($field[2]) ? 8 : 4 }}">{{ old($key, AboutPage::text($key)) }}</textarea>
                @else
                    <input class="input" name="{{ $key }}" value="{{ old($key, AboutPage::text($key)) }}">
                @endif
                @isset($field[2])<span class="text-xs font-normal text-muted-2">{{ $field[2] }}</span>@endisset
                @error($key)<span class="error">{{ $message }}</span>@enderror
            </label>
        @endforeach

        @foreach ($config['images'] ?? [] as $key => $label)
            <div class="field">
                {{ $label }} <span class="font-normal text-muted-2">(opcional; si no hay foto se usan las mascotas o el logo)</span>
                <div class="flex flex-wrap items-center gap-4">
                    @if ($img = AboutPage::image($key))
                        <img src="{{ $img }}" alt="" class="h-24 w-32 rounded-lg object-cover">
                        <label class="flex items-center gap-2 font-normal"><input type="checkbox" name="{{ $key }}_remove" value="1" class="accent-bio-red"> Quitar foto</label>
                    @endif
                    <input class="input max-w-sm" type="file" name="{{ $key }}" accept="image/*">
                </div>
                @error($key)<span class="error">{{ $message }}</span>@enderror
            </div>
        @endforeach

        @isset($listKey)
            <div data-rows data-max="{{ $max }}" class="flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium">Renglones <span class="font-normal text-muted-2">(máximo {{ $max }})</span></span>
                </div>
                <div data-rows-list class="flex flex-col gap-3">
                    @foreach ($rows as $row)
                        @include('admin.about._row', ['fields' => $fields, 'row' => $row])
                    @endforeach
                </div>
                <template data-row-template>
                    @include('admin.about._row', ['fields' => $fields, 'row' => []])
                </template>
                <button type="button" data-row-add class="btn-outline self-start rounded-full">+ Agregar renglón</button>
            </div>
        @endisset

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line pt-5">
            <div class="flex gap-4 text-sm">
                @if ($prev)<a href="{{ route('admin.about.edit', $prev) }}" class="text-muted-2 hover:text-ink">← {{ AboutPage::SECTIONS[$prev]['title'] }}</a>@endif
                @if ($next)<a href="{{ route('admin.about.edit', $next) }}" class="text-muted-2 hover:text-ink">{{ AboutPage::SECTIONS[$next]['title'] }} →</a>@endif
            </div>
            <button class="btn-primary rounded-full px-8">Guardar sección</button>
        </div>
    </form>
</x-layouts.admin>
