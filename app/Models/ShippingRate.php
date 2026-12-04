<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingRate extends Model
{
    public const STATES = [
        'Aguascalientes', 'Baja California', 'Baja California Sur', 'Campeche', 'Chiapas', 'Chihuahua',
        'Ciudad de México', 'Coahuila', 'Colima', 'Durango', 'Estado de México', 'Guanajuato', 'Guerrero',
        'Hidalgo', 'Jalisco', 'Michoacán', 'Morelos', 'Nayarit', 'Nuevo León', 'Oaxaca', 'Puebla', 'Querétaro',
        'Quintana Roo', 'San Luis Potosí', 'Sinaloa', 'Sonora', 'Tabasco', 'Tamaulipas', 'Tlaxcala', 'Veracruz',
        'Yucatán', 'Zacatecas',
    ];

    protected $fillable = [
        'state', 'is_active', 'price_home_per_pallet', 'price_ocurre_per_pallet',
        'min_charge', 'carrier', 'delivery_days', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'price_home_per_pallet' => 'decimal:2',
            'price_ocurre_per_pallet' => 'decimal:2',
            'min_charge' => 'decimal:2',
        ];
    }

    /** Precio por tarima para el tipo de entrega, o null si no está capturado. */
    public function pricePerPallet(string $deliveryMethod): ?float
    {
        $price = $deliveryMethod === 'fletera_ocurre' ? $this->price_ocurre_per_pallet : $this->price_home_per_pallet;

        return $price === null ? null : (float) $price;
    }

    public function hasPrices(): bool
    {
        return $this->price_home_per_pallet !== null || $this->price_ocurre_per_pallet !== null;
    }
}
