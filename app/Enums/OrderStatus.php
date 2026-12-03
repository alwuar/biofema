<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Nuevo = 'nuevo';
    case CotizarFlete = 'cotizar_flete';
    case Confirmado = 'confirmado';
    case EnProduccion = 'en_produccion';
    case ListoRecoger = 'listo_recoger';
    case Enviado = 'enviado';
    case Entregado = 'entregado';
    case Cancelado = 'cancelado';

    public function label(): string
    {
        return match ($this) {
            self::Nuevo => 'Nuevo',
            self::CotizarFlete => 'Cotizar flete',
            self::Confirmado => 'Confirmado',
            self::EnProduccion => 'En producción',
            self::ListoRecoger => 'Listo para recoger',
            self::Enviado => 'Enviado',
            self::Entregado => 'Entregado',
            self::Cancelado => 'Cancelado',
        };
    }

    /** Clases de color para la etiqueta en el panel. */
    public function badge(): string
    {
        return match ($this) {
            self::Nuevo => 'bg-amber-100 text-amber-900',
            self::CotizarFlete => 'bg-red-100 text-red-800',
            self::Confirmado => 'bg-lime-100 text-lime-900',
            self::EnProduccion => 'bg-blue-100 text-blue-900',
            self::ListoRecoger, self::Enviado => 'bg-emerald-100 text-emerald-900',
            self::Entregado => 'bg-green-100 text-green-900',
            self::Cancelado => 'bg-gray-200 text-gray-700',
        };
    }

    /** Siguiente acción sugerida en el panel. */
    public function nextAction(string $deliveryMethod): ?self
    {
        return match ($this) {
            self::Nuevo => self::Confirmado,
            self::Confirmado => self::EnProduccion,
            self::EnProduccion => $deliveryMethod === 'planta' ? self::ListoRecoger : self::Enviado,
            self::ListoRecoger, self::Enviado => self::Entregado,
            default => null,
        };
    }
}
