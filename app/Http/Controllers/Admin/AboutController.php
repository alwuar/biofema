<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\AboutPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Página Nosotros en el panel: una lista de secciones y una pantalla para editar cada una.
 */
class AboutController extends Controller
{
    public function index(): View
    {
        return view('admin.about.index', ['sections' => AboutPage::SECTIONS]);
    }

    public function edit(string $section): View
    {
        $config = AboutPage::section($section) ?? abort(404);

        return view('admin.about.edit', compact('section', 'config'));
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        $config = AboutPage::section($section) ?? abort(404);

        $rules = ['visible' => ['nullable', 'boolean']];
        foreach (array_keys($config['texts'] ?? []) as $key) {
            $rules[$key] = ['nullable', 'string', 'max:5000'];
        }
        foreach (array_keys($config['images'] ?? []) as $key) {
            $rules[$key] = ['nullable', 'image', 'max:6144'];
            $rules["{$key}_remove"] = ['nullable', 'boolean'];
        }
        if (isset($config['list'])) {
            [$listKey, $max, $fields] = $config['list'];
            $rules['rows'] = ['nullable', 'array', "max:{$max}"];
            foreach (array_keys($fields) as $field) {
                $rules["rows.*.{$field}"] = ['nullable', 'string', 'max:300'];
            }
        }

        $data = $request->validate($rules, ['rows.max' => "Esta sección admite hasta :max renglones."]);
        $values = [];

        foreach (array_keys($config['texts'] ?? []) as $key) {
            $values[$key] = $data[$key] ?? null;
        }

        if (isset($config['list'])) {
            // Se guardan en el orden del formulario y sin renglones vacíos.
            $values[$listKey] = collect($data['rows'] ?? [])
                ->map(fn ($row) => collect($fields)->mapWithKeys(fn ($_, $f) => [$f => trim((string) ($row[$f] ?? ''))])->all())
                ->filter(fn ($row) => implode('', $row) !== '')
                ->values()->all();
        }

        foreach (array_keys($config['images'] ?? []) as $key) {
            if ($request->hasFile($key) || $request->boolean("{$key}_remove")) {
                if ($current = Setting::get($key)) {
                    Storage::disk('public')->delete($current);
                }
                $values[$key] = $request->hasFile($key) ? $request->file($key)->store('nosotros', 'public') : null;
            }
        }

        if ($config['toggle'] ?? false) {
            $hidden = collect(Setting::list('about_hidden'))->reject(fn ($s) => $s === $section);
            if (! $request->boolean('visible')) {
                $hidden->push($section);
            }
            $values['about_hidden'] = $hidden->values()->all();
        }

        Setting::put($values);

        return redirect()->route('admin.about.index')->with('status', "Sección «{$config['title']}» guardada.");
    }
}
