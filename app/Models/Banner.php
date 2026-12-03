<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Banner extends Model
{
    protected $fillable = [
        'eyebrow', 'title', 'highlight', 'subtitle', 'cta_text', 'cta_url',
        'image_path', 'starts_at', 'ends_at', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /** Banners activos y dentro de su ventana de fechas. */
    public function scopeLive(Builder $query): Builder
    {
        $now = now();

        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now))
            ->orderBy('sort_order')->orderBy('id');
    }

    public function state(): string
    {
        if (! $this->is_active) {
            return 'Borrador';
        }
        if ($this->starts_at && $this->starts_at->isFuture()) {
            return 'Programado';
        }
        if ($this->ends_at && $this->ends_at->isPast()) {
            return 'Vencido';
        }

        return 'Publicado';
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }
}
