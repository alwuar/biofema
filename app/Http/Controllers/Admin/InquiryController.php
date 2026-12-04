<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\InquiryReply;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('estado', 'pendientes');
        $search = trim((string) $request->query('q'));

        $inquiries = Inquiry::query()
            ->when($status === 'pendientes', fn ($q) => $q->whereIn('status', ['nueva', 'en_proceso']))
            ->when(array_key_exists($status, Inquiry::STATUSES), fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('company', 'like', "%{$search}%")
                ->orWhere('message', 'like', "%{$search}%")))
            ->with('product')->latest()->paginate(20)->withQueryString();

        $counts = Inquiry::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.inquiries.index', compact('inquiries', 'status', 'search', 'counts'));
    }

    public function show(Inquiry $inquiry): View
    {
        return view('admin.inquiries.show', ['inquiry' => $inquiry->load('product')]);
    }

    public function update(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Inquiry::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $inquiry->update($data);

        return redirect()->route('admin.inquiries.show', $inquiry)->with('status', 'Cambios guardados.');
    }

    /** Responde por correo desde el panel y marca el mensaje como respondido. */
    public function reply(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $data = $request->validate(['reply' => ['required', 'string', 'max:5000']], [], ['reply' => 'respuesta']);

        $inquiry->fill(['reply' => $data['reply'], 'replied_at' => now(), 'status' => 'respondida']);

        try {
            Mail::to($inquiry->email, $inquiry->name)->send(new InquiryReply($inquiry));
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['reply' => 'No se pudo enviar el correo. Revisa la configuración de correo e inténtalo de nuevo.']);
        }

        $inquiry->save();

        return redirect()->route('admin.inquiries.show', $inquiry)->with('status', "Respuesta enviada a {$inquiry->email}.");
    }
}
