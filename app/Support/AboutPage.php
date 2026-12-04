<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Contenido de la página «Nosotros». Todo se guarda en `settings` y se edita
 * desde Panel → Nosotros, así la empresa lo cambia sin tocar código.
 */
class AboutPage
{
    /** Textos simples: clave => [etiqueta, tipo de campo]. */
    public const TEXTS = [
        'about_title' => ['Título (también sale en el inicio)', 'input'],
        'about_text' => ['Resumen (también sale en el inicio)', 'textarea'],
        'about_history_title' => ['Título de la historia', 'input'],
        'about_history_text' => ['Nuestra historia', 'textarea'],
        'about_mission' => ['Misión', 'textarea'],
        'about_vision' => ['Visión', 'textarea'],
        'about_plant_title' => ['Título de la planta', 'input'],
        'about_plant_text' => ['Texto de la planta', 'textarea'],
        'about_cta_title' => ['Título de la invitación final', 'input'],
        'about_cta_text' => ['Texto de la invitación final', 'textarea'],
    ];

    /** Listas que se repiten: clave => [etiqueta, número de renglones, campos]. */
    public const LISTS = [
        'about_stats' => ['Cifras', 4, ['value' => 'Cifra', 'label' => 'Descripción']],
        'about_values' => ['Valores', 6, ['title' => 'Valor', 'text' => 'Descripción']],
        'about_milestones' => ['Línea del tiempo', 8, ['year' => 'Año', 'title' => 'Título', 'text' => 'Descripción']],
    ];

    /** Fotos: clave => etiqueta. */
    public const IMAGES = [
        'about_hero_image' => 'Foto principal',
        'about_history_image' => 'Foto de la historia',
        'about_plant_image' => 'Foto de la planta',
    ];

    public static function text(string $key): ?string
    {
        return Setting::get($key);
    }

    /** Renglones de una lista, sin los vacíos. */
    public static function items(string $key): array
    {
        return array_values(array_filter(
            Setting::list($key),
            fn ($row) => is_array($row) && trim(implode('', $row)) !== '',
        ));
    }

    public static function image(string $key): ?string
    {
        $path = Setting::get($key);

        return $path ? asset('storage/'.$path) : null;
    }

    /**
     * Contenido de ejemplo para arrancar. Es INVENTADO: la empresa debe
     * reemplazarlo desde el panel con su información real.
     */
    public static function defaults(): array
    {
        return [
            'about_title' => 'Grupo Biofema, fabricantes yucatecos',
            'about_text' => 'Desde Mérida fabricamos película plástica grado alimenticio para que carnicerías, fruterías, cocinas y supermercados conserven mejor sus productos. Somos una empresa familiar que creció junto con sus clientes.',
            'about_history_title' => 'De un pequeño taller a una planta en Yucatán',
            'about_history_text' => "Todo empezó en 2009 con una sola máquina y un objetivo sencillo: que los negocios de la península tuvieran película plástica de calidad sin esperar semanas a que llegara del centro del país.\n\nCon los años sumamos maquinaria, certificaciones y un equipo que conoce a cada cliente por su nombre. En 2016 nació Yuca Film y en 2021 lanzamos Vita Film para quienes buscaban una opción más resistente.\n\nHoy enviamos a todo México desde nuestra planta en Santa Cruz Palomeque, sin perder el trato cercano con el que empezamos.",
            'about_mission' => 'Proteger y conservar los alimentos de nuestros clientes con película plástica confiable, hecha en Yucatán, a un precio justo y con un servicio cercano.',
            'about_vision' => 'Ser la marca de película plástica preferida por los negocios de alimentos del sureste de México y llegar a cada estado del país.',
            'about_plant_title' => 'Nuestra planta',
            'about_plant_text' => "En Santa Cruz Palomeque, Mérida, producimos y almacenamos cada rollo. Ahí mismo puedes recoger tu pedido sin costo de envío.\n\nTrabajamos con procesos revisados por SGS y materiales aprobados por la FDA para contacto con alimentos.",
            'about_cta_title' => '¿Tienes un negocio de alimentos?',
            'about_cta_text' => 'Escríbenos y te ayudamos a elegir la medida y presentación que mejor te funcione.',
            'about_stats' => [
                ['value' => '15+', 'label' => 'años fabricando en Yucatán'],
                ['value' => '1,200', 'label' => 'negocios atendidos'],
                ['value' => '32', 'label' => 'estados con envíos'],
                ['value' => '2', 'label' => 'marcas propias'],
            ],
            'about_values' => [
                ['title' => 'Calidad sin pretextos', 'text' => 'Cada lote se revisa antes de salir de la planta.'],
                ['title' => 'Trato cercano', 'text' => 'Te atiende una persona, no un sistema.'],
                ['title' => 'Orgullo yucateco', 'text' => 'Generamos empleo y producimos aquí.'],
                ['title' => 'Cumplimos lo que prometemos', 'text' => 'Fechas de entrega claras y factura a tiempo.'],
            ],
            'about_milestones' => [
                ['year' => '2009', 'title' => 'Primer taller', 'text' => 'Arrancamos con una máquina en Mérida.'],
                ['year' => '2013', 'title' => 'Nueva planta', 'text' => 'Nos mudamos a Santa Cruz Palomeque.'],
                ['year' => '2016', 'title' => 'Nace Yuca Film', 'text' => 'Nuestra primera marca propia.'],
                ['year' => '2019', 'title' => 'Certificación SGS', 'text' => 'Procesos revisados por un tercero.'],
                ['year' => '2021', 'title' => 'Llega Vita Film', 'text' => 'Más resistencia para uso rudo.'],
                ['year' => '2026', 'title' => 'Tienda en línea', 'text' => 'Ahora puedes pedir desde cualquier lugar de México.'],
            ],
        ];
    }
}
