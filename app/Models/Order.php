<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const DELIVERY_METHODS = [
        'planta' => 'Recoger en planta',
        'fletera_domicilio' => 'Fletera a domicilio',
        'fletera_ocurre' => 'Fletera ocurre (recoge en sucursal)',
    ];

    public const PAYMENT_METHODS = [
        'tarjeta' => 'Tarjeta',
        'transferencia' => 'Transferencia',
        'oxxo' => 'OXXO',
    ];

    public const PAYMENT_STATUSES = [
        'pendiente' => 'Pendiente',
        'pagado' => 'Pagado',
        'reembolsado' => 'Reembolsado',
    ];

    public const TAX_REGIMES = [
        '601' => '601 General de Ley Personas Morales',
        '603' => '603 Personas Morales con Fines no Lucrativos',
        '605' => '605 Sueldos y Salarios',
        '606' => '606 Arrendamiento',
        '612' => '612 Personas Físicas con Actividades Empresariales y Profesionales',
        '616' => '616 Sin obligaciones fiscales',
        '621' => '621 Incorporación Fiscal',
        '625' => '625 Actividades Empresariales vía Plataformas Tecnológicas',
        '626' => '626 Régimen Simplificado de Confianza',
    ];

    public const CFDI_USES = [
        'G01' => 'G01 Adquisición de mercancías',
        'G03' => 'G03 Gastos en general',
        'S01' => 'S01 Sin efectos fiscales',
    ];

    protected $fillable = [
        'number', 'status', 'payment_status', 'payment_method',
        'business_name', 'requester_name', 'phone', 'email',
        'delivery_method', 'destination_state', 'destination_city', 'destination_zip', 'address', 'pallets', 'total_weight_kg', 'carrier', 'tracking_number',
        'requires_invoice', 'rfc', 'tax_name', 'tax_zip', 'tax_regime', 'cfdi_use', 'invoice_email',
        'coupon_code', 'subtotal', 'discount', 'shipping', 'total',
        'notes', 'admin_notes', 'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'requires_invoice' => 'boolean',
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'shipping' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function usesFreight(): bool
    {
        return $this->delivery_method !== 'planta';
    }

    public function deliveryLabel(): string
    {
        return self::DELIVERY_METHODS[$this->delivery_method] ?? $this->delivery_method;
    }

    public function paymentLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function boxes(): int
    {
        return (int) $this->items->sum('quantity');
    }

    /** Recalcula el total cuando cambia el flete. */
    public function recalculateTotal(): void
    {
        $this->total = round((float) $this->subtotal - (float) $this->discount + (float) ($this->shipping ?? 0), 2);
    }

    public static function nextNumber(): string
    {
        $last = (int) static::query()->max('id');

        return (string) (1001 + $last);
    }

    public function whatsappUrl(?string $text = null): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->phone);
        if (strlen($digits) === 10) {
            $digits = '52'.$digits;
        }

        return $digits ? 'https://wa.me/'.$digits.($text ? '?text='.rawurlencode($text) : '') : null;
    }
}
