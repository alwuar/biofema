<div data-row class="flex flex-wrap items-end gap-3 rounded-xl bg-paper p-3">
    @foreach ($fields as $field => $label)
        <label @class(['field text-xs', 'w-24' => $field === 'year' || $field === 'value', 'min-w-40 flex-1' => ! in_array($field, ['year', 'value'])])>{{ $label }}
            <input class="input" data-name="{{ $field }}" value="{{ $row[$field] ?? '' }}">
        </label>
    @endforeach
    <div class="flex gap-1">
        <button type="button" data-row-up class="grid size-11 place-items-center rounded-lg border border-line bg-white hover:border-bio-green" aria-label="Subir renglón">↑</button>
        <button type="button" data-row-down class="grid size-11 place-items-center rounded-lg border border-line bg-white hover:border-bio-green" aria-label="Bajar renglón">↓</button>
        <button type="button" data-row-remove class="grid size-11 place-items-center rounded-lg border border-line bg-white text-bio-red-700 hover:border-bio-red" aria-label="Quitar renglón">✕</button>
    </div>
</div>
