<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', ['fields' => Setting::FIELDS]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = collect(Setting::FIELDS)->map(fn () => ['nullable', 'string', 'max:5000'])->all();
        $rules['email'] = ['nullable', 'email'];
        $rules['orders_email'] = ['nullable', 'email'];

        Setting::put($request->validate($rules));

        return redirect()->route('admin.settings.edit')->with('status', 'Ajustes guardados.');
    }
}
