<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Setting;
use App\Models\ShippingRate;
use Illuminate\Support\Collection;

/**
 * Cálculo del flete por tarimas.
 *
 * 1. Con las medidas de la caja y de la tarima se calcula cuántas cajas caben en una tarima
 *    (cajas por cama × número de camas según la altura máxima, sin pasar el peso máximo).
 * 2. Cada producto del pedido ocupa una fracción de tarima (cajas ÷ cajas por tarima).
 *    Se suman y se redondea hacia arriba: eso son las tarimas a enviar.
 * 3. Tarimas × precio por tarima del estado (domicilio u ocurre), respetando el cobro mínimo.
 */
class Shipping
{
    /** Medidas de la tarima: clave => [etiqueta, valor por omisión]. */
    public const PALLET = [
        'pallet_length_cm' => ['Largo de la tarima (cm)', 120],
        'pallet_width_cm' => ['Ancho de la tarima (cm)', 100],
        'pallet_base_height_cm' => ['Alto de la tarima vacía (cm)', 15],
        'pallet_max_height_cm' => ['Altura máxima con carga (cm)', 180],
        'pallet_max_weight_kg' => ['Peso máximo por tarima (kg)', 1000],
    ];

    public static function pallet(string $key): float
    {
        return (float) Setting::get($key, (string) self::PALLET[$key][1]);
    }

    /**
     * Cuántas cajas de este producto caben en una tarima, con el desglose del cálculo.
     *
     * @return array{boxes: ?int, per_layer: ?int, layers: ?int, by_weight: ?int, manual: bool}
     */
    public static function palletCapacity(Product $product): array
    {
        $result = ['boxes' => null, 'per_layer' => null, 'layers' => null, 'by_weight' => null, 'manual' => false];

        if ($product->boxes_per_pallet) {
            return ['boxes' => (int) $product->boxes_per_pallet, 'manual' => true] + $result;
        }

        $l = (float) $product->box_length_cm;
        $w = (float) $product->box_width_cm;
        $h = (float) $product->box_height_cm;
        if ($l <= 0 || $w <= 0 || $h <= 0) {
            return $result;
        }

        $palletL = self::pallet('pallet_length_cm');
        $palletW = self::pallet('pallet_width_cm');
        $usableHeight = self::pallet('pallet_max_height_cm') - self::pallet('pallet_base_height_cm');

        // Se prueba la caja en los dos sentidos sobre la tarima y se queda el que acomoda más.
        $perLayer = max(
            intdiv((int) floor($palletL), (int) ceil($l)) * intdiv((int) floor($palletW), (int) ceil($w)),
            intdiv((int) floor($palletL), (int) ceil($w)) * intdiv((int) floor($palletW), (int) ceil($l)),
        );
        $layers = (int) floor($usableHeight / $h);
        $boxes = $perLayer * $layers;

        $byWeight = null;
        $maxWeight = self::pallet('pallet_max_weight_kg');
        if ($product->box_weight_kg > 0 && $maxWeight > 0) {
            $byWeight = (int) floor($maxWeight / (float) $product->box_weight_kg);
            $boxes = min($boxes, $byWeight);
        }

        return [
            'boxes' => $boxes > 0 ? $boxes : null,
            'per_layer' => $perLayer,
            'layers' => $layers,
            'by_weight' => $byWeight,
            'manual' => false,
        ];
    }

    public static function boxesPerPallet(Product $product): ?int
    {
        return self::palletCapacity($product)['boxes'];
    }

    /**
     * Cotización del flete para unas líneas de carrito o de pedido.
     *
     * @param  Collection<int, object{product: ?Product, quantity: int, total: float}>  $lines
     * @return object{boxes: int, weight: ?float, fraction: ?float, pallets: ?int, rate: ?ShippingRate, price: ?float, reason: ?string}
     */
    public static function quote(Collection $lines, ?string $state, string $deliveryMethod): object
    {
        $boxes = (int) $lines->sum('quantity');
        $fraction = 0.0;
        $weight = 0.0;
        $weightKnown = true;
        $palletsKnown = true;

        foreach ($lines as $line) {
            $capacity = $line->product ? self::boxesPerPallet($line->product) : null;
            if (! $capacity) {
                $palletsKnown = false;
            } else {
                $fraction += $line->quantity / $capacity;
            }
            if ($line->product?->box_weight_kg > 0) {
                $weight += $line->quantity * (float) $line->product->box_weight_kg;
            } else {
                $weightKnown = false;
            }
        }

        $pallets = $palletsKnown && $boxes > 0 ? max(1, (int) ceil(round($fraction, 4))) : null;
        $rate = $state ? ShippingRate::query()->where('state', $state)->where('is_active', true)->first() : null;
        $perPallet = $rate?->pricePerPallet($deliveryMethod);

        $price = null;
        $reason = null;
        if ($deliveryMethod === 'planta') {
            $price = 0.0;
        } elseif (! $state) {
            $reason = 'Elige el estado de destino.';
        } elseif (! $rate || $perPallet === null) {
            $reason = 'Todavía no tenemos tarifa para este destino: te enviamos la cotización.';
        } elseif ($pallets === null) {
            $reason = 'Te enviamos la cotización del flete.';
        } else {
            $price = round(max($pallets * $perPallet, (float) ($rate->min_charge ?? 0)), 2);
        }

        return (object) [
            'boxes' => $boxes,
            'weight' => $weightKnown ? round($weight, 2) : null,
            'fraction' => $palletsKnown ? round($fraction, 2) : null,
            'pallets' => $pallets,
            'rate' => $rate,
            'price' => $price,
            'reason' => $reason,
        ];
    }

    /** Datos para el cálculo en vivo del checkout. */
    public static function clientData(Collection $lines): array
    {
        $palletsKnown = $lines->every(fn ($l) => $l->product && self::boxesPerPallet($l->product));

        return [
            'fraction' => $palletsKnown ? round($lines->sum(fn ($l) => $l->quantity / self::boxesPerPallet($l->product)), 4) : null,
            'rates' => ShippingRate::query()->where('is_active', true)->get()
                ->mapWithKeys(fn (ShippingRate $r) => [$r->state => [
                    'home' => $r->price_home_per_pallet === null ? null : (float) $r->price_home_per_pallet,
                    'ocurre' => $r->price_ocurre_per_pallet === null ? null : (float) $r->price_ocurre_per_pallet,
                    'min' => (float) ($r->min_charge ?? 0),
                    'days' => $r->delivery_days,
                ]])->all(),
        ];
    }
}
