<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    public const TYPES = [
        'pregunta' => 'Pregunta',
        'cotizacion' => 'Cotización',
    ];

    /** Estado => [etiqueta, clases de la etiqueta en el panel]. */
    public const STATUSES = [
        'nueva' => ['Sin responder', 'bg-red-100 text-red-800'],
        'en_proceso' => ['En proceso', 'bg-amber-100 text-amber-900'],
        'respondida' => ['Respondida', 'bg-green-100 text-green-900'],
        'cerrada' => ['Cerrada', 'bg-gray-200 text-gray-700'],
    ];

    protected $fillable = [
        'type', 'status', 'name', 'email', 'phone', 'company', 'product_id', 'boxes',
        'destination', 'message', 'reply', 'replied_at', 'admin_notes', 'ip',
    ];

    protected function casts(): array
    {
        return ['replied_at' => 'datetime'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status][0] ?? $this->status;
    }

    public function statusBadge(): string
    {
        return self::STATUSES[$this->status][1] ?? 'bg-gray-200 text-gray-700';
    }

    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->phone);
        if (strlen($digits) === 10) {
            $digits = '52'.$digits;
        }

        return $digits ? 'https://wa.me/'.$digits.'?text='.rawurlencode("Hola {$this->name}, te escribimos de Biofema sobre tu mensaje.") : null;
    }
}
