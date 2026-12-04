<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const BRANDS = [
        'yuca-film' => 'Yuca Film',
        'vita-film' => 'Vita Film',
    ];

    protected $fillable = [
        'brand', 'sku', 'name', 'slug', 'description', 'width_cm', 'length_m', 'gauge_um',
        'rolls_per_box', 'box_length_cm', 'box_width_cm', 'box_height_cm', 'box_weight_kg', 'boxes_per_pallet', 'price', 'stock', 'low_stock_threshold', 'image_path', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'width_cm' => 'decimal:2',
            'length_m' => 'decimal:2',
            'box_length_cm' => 'decimal:2',
            'box_width_cm' => 'decimal:2',
            'box_height_cm' => 'decimal:2',
            'box_weight_kg' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function brandName(): string
    {
        return self::BRANDS[$this->brand] ?? $this->brand;
    }

    public function brandLogo(): string
    {
        return asset('images/'.$this->brand.'.png');
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? asset('storage/'.$this->image_path) : null;
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->low_stock_threshold;
    }

    /** Valor numérico sin ceros sobrantes (30.00 → 30). */
    public static function num($value): string
    {
        return $value === null ? '—' : rtrim(rtrim(number_format((float) $value, 2, '.', ','), '0'), '.');
    }
}
