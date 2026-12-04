<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\AboutPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function edit(): View
    {
        return view('admin.about');
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [];
        foreach (array_keys(AboutPage::TEXTS) as $key) {
            $rules[$key] = ['nullable', 'string', 'max:5000'];
        }
        foreach (AboutPage::LISTS as $key => [, $rows, $fields]) {
            $rules[$key] = ['nullable', 'array', "max:{$rows}"];
            foreach (array_keys($fields) as $field) {
                $rules["{$key}.*.{$field}"] = ['nullable', 'string', 'max:300'];
            }
        }
        foreach (array_keys(AboutPage::IMAGES) as $key) {
            $rules[$key] = ['nullable', 'image', 'max:6144'];
            $rules["{$key}_remove"] = ['nullable', 'boolean'];
        }

        $data = $request->validate($rules);
        $values = [];

        foreach (array_keys(AboutPage::TEXTS) as $key) {
            $values[$key] = $data[$key] ?? null;
        }

        // Guarda solo los renglones que tienen algo escrito.
        foreach (AboutPage::LISTS as $key => [, , $fields]) {
            $values[$key] = collect($data[$key] ?? [])
                ->map(fn ($row) => collect($fields)->mapWithKeys(fn ($_, $f) => [$f => trim((string) ($row[$f] ?? ''))])->all())
                ->filter(fn ($row) => implode('', $row) !== '')
                ->values()->all();
        }

        foreach (array_keys(AboutPage::IMAGES) as $key) {
            $current = Setting::get($key);
            if ($request->hasFile($key) || $request->boolean("{$key}_remove")) {
                if ($current) {
                    Storage::disk('public')->delete($current);
                }
                $values[$key] = $request->hasFile($key) ? $request->file($key)->store('nosotros', 'public') : null;
            }
        }

        Setting::put($values);

        return redirect()->route('admin.about.edit')->with('status', 'La página Nosotros se actualizó.');
    }
}
