<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Setting;
use App\Models\ShippingRate;
use App\Services\Shipping;
use App\Models\User;
use App\Support\AboutPage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Datos de arranque. Los productos, precios y medidas son de ejemplo:
     * se reemplazan desde el panel con la información real de Grupo Biofema.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@biofema.mx')],
            ['name' => 'Administrador', 'password' => env('ADMIN_PASSWORD', 'cambiar-esta-clave'), 'is_admin' => true],
        );

        // [marca, sku, nombre, ancho, largo, calibre, rollos/caja, precio, caja: largo × ancho × alto cm, kg]
        $products = [
            ['yuca-film', 'YF-01', 'Yuca Film 30 cm', 30, 300, 12, 6, 640, [33, 24, 22, 7.5]],
            ['yuca-film', 'YF-02', 'Yuca Film 38 cm', 38, 300, 12, 6, 760, [41, 24, 22, 9]],
            ['yuca-film', 'YF-03', 'Yuca Film 45 cm', 45, 1500, 12, 4, 1850, [48, 30, 30, 22]],
            ['vita-film', 'VF-01', 'Vita Film 30 cm', 30, 300, 10, 6, 590, [33, 24, 22, 6.5]],
            ['vita-film', 'VF-02', 'Vita Film 38 cm', 38, 300, 10, 6, 720, [41, 24, 22, 8]],
            ['vita-film', 'VF-03', 'Vita Film 45 cm', 45, 1500, 10, 4, 1740, [48, 30, 30, 19]],
        ];

        foreach ($products as $i => [$brand, $sku, $name, $width, $length, $gauge, $rolls, $price, $box]) {
            Product::query()->firstOrCreate(['sku' => $sku], [
                'brand' => $brand,
                'name' => $name,
                'slug' => Str::slug($name),
                'width_cm' => $width,
                'length_m' => $length,
                'gauge_um' => $gauge,
                'rolls_per_box' => $rolls,
                'box_length_cm' => $box[0],
                'box_width_cm' => $box[1],
                'box_height_cm' => $box[2],
                'box_weight_kg' => $box[3],
                'price' => $price,
                'stock' => 40,
                'is_active' => true,
                'sort_order' => $i,
            ]);
        }

        Banner::query()->firstOrCreate(['title' => 'Película plástica'], [
            'eyebrow' => 'Promoción del mes',
            'highlight' => 'grado alimenticio',
            'subtitle' => 'Yuca Film y Vita Film protegen y conservan tus alimentos. Hecho en Mérida, Yucatán, con calidad certificada.',
            'cta_text' => 'Ver productos',
            'cta_url' => '/#productos',
            'is_active' => true,
        ]);

        $coupons = [
            ['BIENVENIDO10', '10% de descuento', 'En tu primera compra', 'percent', 10, null, null],
            ['MAYOREO15', '15% por mayoreo', 'Al comprar 10 cajas o más', 'percent', 15, null, 10],
            ['FLETE200', '$200 de descuento', 'En pedidos mayores a $5,000', 'fixed', 200, 5000, null],
        ];
        foreach ($coupons as [$code, $headline, $desc, $type, $value, $minSubtotal, $minBoxes]) {
            Coupon::query()->firstOrCreate(['code' => $code], [
                'headline' => $headline, 'description' => $desc, 'type' => $type, 'value' => $value,
                'min_subtotal' => $minSubtotal, 'min_boxes' => $minBoxes,
                'expires_at' => now()->addMonths(3), 'is_active' => true, 'show_on_home' => true,
            ]);
        }

        $defaults = [
            'company_name' => 'Grupo Biofema S de RL de CV',
            'phone' => '',
            'whatsapp' => '',
            'email' => '',
            'orders_email' => '',
            'address' => 'Santa Cruz Palomeque, 97315 Mérida, Yucatán',
            'hours_weekdays' => 'Lunes a viernes 8:00 a.m. – 4:30 p.m.',
            'hours_saturday' => 'Sábado 8:00 a.m. – 1:00 p.m.',
            'yuca_text' => 'Escribe aquí para qué se usa Yuca Film y a quién va dirigida.',
            'vita_text' => 'Escribe aquí para qué se usa Vita Film y a quién va dirigida.',
            'bank_details' => '',
            'topbar_text' => 'Envíos a todo México · Recoge en planta Mérida · Cupón BIENVENIDO10',
        ];
        // Medidas de tarima estándar (120 × 100 cm).
        foreach (Shipping::PALLET as $key => [, $value]) {
            $defaults[$key] = (string) $value;
        }

        // Tarifas por estado: DE EJEMPLO. Solo se activan los de la península; el resto queda «por cotizar».
        $examples = [
            'Yucatán' => [1200, 900, 600, 'Fletera local', '1 a 2 días'],
            'Campeche' => [2800, 2300, 1500, 'Fletera', '2 a 3 días'],
            'Quintana Roo' => [3200, 2700, 1800, 'Fletera', '2 a 3 días'],
        ];
        foreach (ShippingRate::STATES as $state) {
            [$home, $ocurre, $min, $carrier, $days] = $examples[$state] ?? [null, null, null, null, null];
            ShippingRate::query()->firstOrCreate(['state' => $state], [
                'is_active' => isset($examples[$state]),
                'price_home_per_pallet' => $home,
                'price_ocurre_per_pallet' => $ocurre,
                'min_charge' => $min,
                'carrier' => $carrier,
                'delivery_days' => $days,
            ]);
        }

        // Textos de la página Nosotros: son de EJEMPLO, la empresa los cambia en Panel → Nosotros.
        $defaults += AboutPage::defaults();

        foreach ($defaults as $key => $value) {
            Setting::query()->firstOrCreate(
                ['key' => $key],
                ['value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value],
            );
        }
    }
}
