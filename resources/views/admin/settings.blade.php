@php($long = ['about_text', 'yuca_text', 'vita_text', 'bank_details'])
<x-layouts.admin title="Empresa y contacto">
    <h1 class="mb-1 font-display text-3xl font-bold">Empresa y contacto</h1>
    <p class="mb-6 text-sm text-muted-2">Lo que escribas aquí aparece en la tienda, los correos y la página de confirmación.</p>
    <form method="POST" action="{{ route('admin.settings.update') }}" class="card grid max-w-4xl gap-5 p-6 sm:grid-cols-2">
        @csrf @method('PUT')
        @foreach ($fields as $key => $label)
            <label @class(['field', 'sm:col-span-2' => in_array($key, $long)])>{{ $label }}
                @if (in_array($key, $long))
                    <textarea class="input" name="{{ $key }}" rows="4">{{ old($key, \App\Models\Setting::get($key)) }}</textarea>
                @else
                    <input class="input" name="{{ $key }}" value="{{ old($key, \App\Models\Setting::get($key)) }}">
                @endif
                @error($key)<span class="error">{{ $message }}</span>@enderror
            </label>
        @endforeach
        <div class="flex justify-end sm:col-span-2"><button class="btn-primary">Guardar</button></div>
    </form>
</x-layouts.admin>
