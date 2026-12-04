<?php

namespace App\Http\Controllers;

use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function create(Request $request): View
    {
        return view('store.inquiry', [
            'products' => Product::query()->active()->get(),
            'type' => $request->query('tipo') === 'cotizacion' ? 'cotizacion' : 'pregunta',
            'productId' => $request->integer('producto') ?: null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Campo trampa: las personas no lo ven; si viene lleno es un robot.
        if (filled($request->input('website'))) {
            return back()->with('inquiry_sent', true);
        }

        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(Inquiry::TYPES))],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:20'],
            'company' => ['nullable', 'string', 'max:160'],
            'product_id' => ['nullable', 'integer', Rule::exists('products', 'id')],
            'boxes' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'destination' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:5', 'max:3000'],
        ], [], [
            'name' => 'nombre', 'phone' => 'teléfono', 'company' => 'negocio', 'boxes' => 'cajas',
            'destination' => 'destino', 'message' => 'mensaje',
        ]);

        $inquiry = Inquiry::create($data + ['status' => 'nueva', 'ip' => $request->ip()]);

        $to = Setting::get('orders_email') ?: Setting::get('email');
        if ($to) {
            try {
                Mail::to($to)->send(new InquiryReceived($inquiry->load('product')));
            } catch (\Throwable $e) {
                // El mensaje ya quedó guardado en el panel aunque falle el correo.
                Log::warning("No se pudo enviar el aviso de la pregunta #{$inquiry->id}: {$e->getMessage()}");
            }
        }

        return back()->with('inquiry_sent', true);
    }
}
