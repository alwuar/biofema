<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Ajustes editables desde el panel (datos de contacto, textos de Nosotros, etc.).
 */
class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    /** Campos que aparecen en el panel, con su etiqueta. */
    public const FIELDS = [
        'company_name' => 'Nombre de la empresa',
        'phone' => 'Teléfono',
        'whatsapp' => 'WhatsApp (10 dígitos)',
        'email' => 'Correo de contacto',
        'orders_email' => 'Correo que recibe los pedidos',
        'address' => 'Dirección de la planta',
        'hours_weekdays' => 'Horario lunes a viernes',
        'hours_saturday' => 'Horario sábado',
        'yuca_text' => 'Descripción de Yuca Film',
        'vita_text' => 'Descripción de Vita Film',
        'bank_details' => 'Datos para transferencia',
        'topbar_text' => 'Texto de la barra superior',
    ];

    public static function get(string $key, ?string $default = null): ?string
    {
        $all = Cache::rememberForever('settings', fn () => static::query()->pluck('value', 'key')->all());

        return $all[$key] ?? $default;
    }

    /** Lee un ajuste guardado como lista JSON (valores, cifras, historia…). */
    public static function list(string $key): array
    {
        $decoded = json_decode((string) static::get($key), true);

        return is_array($decoded) ? $decoded : [];
    }

    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            if (is_array($value)) {
                $value = json_encode(array_values($value), JSON_UNESCAPED_UNICODE);
            }
            static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget('settings');
    }
}
