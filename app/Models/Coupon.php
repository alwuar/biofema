<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'headline', 'description', 'type', 'value', 'min_subtotal', 'min_boxes',
        'max_uses', 'used_count', 'starts_at', 'expires_at', 'is_active', 'show_on_home',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_subtotal' => 'decimal:2',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
            'show_on_home' => 'boolean',
        ];
    }

    protected function code(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            set: fn (string $value) => strtoupper(trim($value)),
        );
    }

    public function scopeLive(Builder $query): Builder
    {
        $now = now();

        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now))
            ->where(fn ($q) => $q->whereNull('max_uses')->orWhereColumn('used_count', '<', 'max_uses'));
    }

    /**
     * Revisa si el cupón aplica a un carrito. Devuelve null si aplica o el motivo si no.
     */
    public function rejectionReason(float $subtotal, int $boxes): ?string
    {
        $now = now();

        if (! $this->is_active || ($this->starts_at && $this->starts_at->gt($now))) {
            return 'Ese cupón no está activo.';
        }
        if ($this->expires_at && $this->expires_at->lt($now)) {
            return 'Ese cupón ya venció.';
        }
        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) {
            return 'Ese cupón ya alcanzó su límite de usos.';
        }
        if ($this->min_subtotal !== null && $subtotal < (float) $this->min_subtotal) {
            return 'Este cupón aplica en compras desde $'.number_format((float) $this->min_subtotal, 2).'.';
        }
        if ($this->min_boxes !== null && $boxes < $this->min_boxes) {
            return "Este cupón aplica desde {$this->min_boxes} cajas.";
        }

        return null;
    }

    public function discountFor(float $subtotal): float
    {
        $discount = $this->type === 'percent'
            ? $subtotal * ((float) $this->value / 100)
            : (float) $this->value;

        return round(min($discount, $subtotal), 2);
    }

    public function summary(): string
    {
        return $this->type === 'percent'
            ? Product::num($this->value).'%'
            : '$'.number_format((float) $this->value, 2);
    }
}
