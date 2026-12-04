<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Setting;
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
        User::query()->updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@biofema.mx')],
            ['name' => 'Administrador', 'password' => env('ADMIN_PASSWORD', 'cambiar-esta-clave'), 'is_admin' => true],
        );

        $products = [
            ['yuca-film', 'YF-01', 'Yuca Film 30 cm', 30, 300, 12, 6, 640],
            ['yuca-film', 'YF-02', 'Yuca Film 38 cm', 38, 300, 12, 6, 760],
            ['yuca-film', 'YF-03', 'Yuca Film 45 cm', 45, 1500, 12, 4, 1850],
            ['vita-film', 'VF-01', 'Vita Film 30 cm', 30, 300, 10, 6, 590],
            ['vita-film', 'VF-02', 'Vita Film 38 cm', 38, 300, 10, 6, 720],
            ['vita-film', 'VF-03', 'Vita Film 45 cm', 45, 1500, 10, 4, 1740],
        ];

        foreach ($products as $i => [$brand, $sku, $name, $width, $length, $gauge, $rolls, $price]) {
            Product::query()->updateOrCreate(['sku' => $sku], [
                'brand' => $brand,
                'name' => $name,
                'slug' => Str::slug($name),
                'width_cm' => $width,
                'length_m' => $length,
                'gauge_um' => $gauge,
                'rolls_per_box' => $rolls,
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
