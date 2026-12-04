<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Mail\OrderPlaced;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Mail::fake();
    }

    private function checkoutData(array $overrides = []): array
    {
        return array_merge([
            'business_name' => 'Carnicería El Toro',
            'requester_name' => 'Juan Pérez',
            'phone' => '9991234567',
            'email' => 'juan@example.com',
            'delivery_method' => 'planta',
            'requires_invoice' => '0',
            'payment_method' => 'transferencia',
        ], $overrides);
    }

    public function test_home_shows_products_coupons_and_banner(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Yuca Film 30 cm')
            ->assertSee('BIENVENIDO10')
            ->assertSee('grado alimenticio');
    }

    public function test_customer_can_add_to_cart_apply_coupon_and_place_order(): void
    {
        $product = Product::where('sku', 'YF-01')->first();
        $stock = $product->stock;

        $this->post(route('cart.add', $product), ['quantity' => 2])->assertRedirect(route('cart.show'));
        $this->post(route('cart.coupon'), ['code' => 'bienvenido10'])->assertSessionHasNoErrors();

        $this->get(route('cart.show'))->assertOk()->assertSee('Cupón')->assertSee('BIENVENIDO10');

        $response = $this->post(route('checkout.store'), $this->checkoutData());

        $order = Order::firstOrFail();
        $response->assertRedirect(route('checkout.thanks', $order->number));

        $expectedSubtotal = 2 * (float) $product->price;
        $this->assertSame(OrderStatus::Nuevo, $order->status);
        $this->assertEquals($expectedSubtotal, (float) $order->subtotal);
        $this->assertEquals(round($expectedSubtotal * 0.10, 2), (float) $order->discount);
        $this->assertEquals(0.0, (float) $order->shipping);
        $this->assertEquals(2, $order->items()->sum('quantity'));
        $this->assertEquals($stock - 2, $product->fresh()->stock);
        $this->assertEquals(1, Coupon::where('code', 'BIENVENIDO10')->value('used_count'));

        Mail::assertSent(OrderPlaced::class, fn ($mail) => $mail->hasTo('juan@example.com'));

        $this->get(route('checkout.thanks', $order->number))->assertOk()->assertSee('#'.$order->number);
        $this->get(route('cart.show'))->assertSee('Tu carrito está vacío');
    }

    public function test_freight_orders_wait_for_a_quote(): void
    {
        $product = Product::first();
        $this->post(route('cart.add', $product));

        $this->post(route('checkout.store'), $this->checkoutData([
            'delivery_method' => 'fletera_domicilio',
            'destination_state' => 'Chiapas',
            'destination_city' => 'Tuxtla Gutiérrez',
            'destination_zip' => '29000',
            'address' => 'Calle 10 #20',
        ]))->assertSessionHasNoErrors();

        $order = Order::firstOrFail();
        $this->assertSame(OrderStatus::CotizarFlete, $order->status);
        $this->assertNull($order->shipping);
    }

    public function test_freight_requires_destination_and_invoice_requires_tax_data(): void
    {
        $this->post(route('cart.add', Product::first()));

        $this->post(route('checkout.store'), $this->checkoutData([
            'delivery_method' => 'fletera_ocurre',
            'requires_invoice' => '1',
        ]))->assertSessionHasErrors(['destination_state', 'destination_city', 'destination_zip', 'rfc', 'tax_name', 'tax_zip', 'tax_regime', 'cfdi_use', 'invoice_email']);

        $this->assertSame(0, Order::count());
    }

    public function test_coupon_minimum_boxes_is_enforced(): void
    {
        $this->post(route('cart.add', Product::first()), ['quantity' => 2]);

        $this->post(route('cart.coupon'), ['code' => 'MAYOREO15'])->assertSessionHasErrors('code');
        $this->post(route('cart.coupon'), ['code' => 'NOEXISTE'])->assertSessionHasErrors('code');
    }

    public function test_thanks_page_is_private_to_the_session(): void
    {
        $order = Order::create([
            'number' => '9999', 'payment_method' => 'oxxo', 'business_name' => 'X', 'requester_name' => 'X',
            'phone' => '1', 'email' => 'x@x.com', 'delivery_method' => 'planta', 'subtotal' => 1, 'total' => 1,
        ]);

        $this->get(route('checkout.thanks', $order->number))->assertNotFound();
    }

    public function test_admin_area_requires_an_admin(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $this->actingAs(User::create(['name' => 'Cliente', 'email' => 'cliente@example.com', 'password' => 'secreto-123', 'is_admin' => false]))
            ->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_quotes_freight_and_cancels_order_returning_stock(): void
    {
        $admin = User::where('is_admin', true)->first();
        $product = Product::first();
        $this->post(route('cart.add', $product), ['quantity' => 3]);
        $this->post(route('checkout.store'), $this->checkoutData([
            'delivery_method' => 'fletera_ocurre', 'destination_state' => 'Jalisco', 'destination_city' => 'Guadalajara', 'destination_zip' => '44100',
        ]));
        $order = Order::firstOrFail();
        $stockAfterOrder = $product->fresh()->stock;

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('#'.$order->number);
        $this->actingAs($admin)->get(route('admin.orders.show', $order))->assertOk();

        $this->actingAs($admin)->put(route('admin.orders.update', $order), [
            'status' => 'cotizar_flete', 'payment_status' => 'pendiente', 'shipping' => '450',
        ])->assertRedirect();

        $order->refresh();
        $this->assertSame(OrderStatus::Nuevo, $order->status);
        $this->assertEquals((float) $order->subtotal + 450, (float) $order->total);

        $this->actingAs($admin)->put(route('admin.orders.update', $order), [
            'status' => 'cancelado', 'payment_status' => 'pendiente', 'shipping' => '450', 'cancel_reason' => 'Cliente desistió',
        ])->assertRedirect();

        $this->assertEquals($stockAfterOrder + 3, $product->fresh()->stock);
    }

    public function test_admin_can_manage_catalog_pages(): void
    {
        $admin = User::where('is_admin', true)->first();

        foreach (['admin.products.index', 'admin.products.create', 'admin.banners.index', 'admin.banners.create',
            'admin.coupons.index', 'admin.coupons.create', 'admin.settings.edit', 'admin.orders.index'] as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk();
        }

        $this->actingAs($admin)->post(route('admin.coupons.store'), [
            'code' => 'verano20', 'headline' => '20% de verano', 'type' => 'percent', 'value' => 20,
            'is_active' => '1', 'show_on_home' => '1',
        ])->assertRedirect(route('admin.coupons.index'));
        $this->assertDatabaseHas('coupons', ['code' => 'VERANO20']);

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'phone' => '999 123 4567', 'email' => 'ventas@example.com',
        ])->assertRedirect();
        $this->get('/')->assertSee('999 123 4567');
    }

    public function test_about_page_shows_editable_content(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Misión')
            ->assertSee('Lo que nos mueve')
            ->assertSee('2009');
    }

    public function test_admin_edits_about_page_by_sections(): void
    {
        $admin = User::where('is_admin', true)->first();

        $this->actingAs($admin)->get(route('admin.about.index'))->assertOk()->assertSee('Línea del tiempo');
        foreach (array_keys(\App\Support\AboutPage::SECTIONS) as $section) {
            $this->actingAs($admin)->get(route('admin.about.edit', $section))->assertOk();
        }
        $this->actingAs($admin)->get(route('admin.about.edit', 'no-existe'))->assertNotFound();

        // Texto
        $this->actingAs($admin)->put(route('admin.about.update', 'mision-vision'), [
            'visible' => '1', 'about_mission' => 'Nueva misión de prueba', 'about_vision' => 'Visión',
        ])->assertRedirect(route('admin.about.index'));

        // Lista: se guarda en el orden enviado y sin renglones vacíos
        $this->actingAs($admin)->put(route('admin.about.update', 'valores'), [
            'visible' => '1',
            'rows' => [['title' => 'Honestidad', 'text' => 'Siempre'], ['title' => '', 'text' => ''], ['title' => 'Servicio', 'text' => '']],
        ])->assertRedirect();
        $this->assertSame(['Honestidad', 'Servicio'], array_column(\App\Models\Setting::list('about_values'), 'title'));

        // Ocultar una sección
        $this->actingAs($admin)->put(route('admin.about.update', 'linea-del-tiempo'), [
            'visible' => '0', 'rows' => [['year' => '1999', 'title' => 'Inicio', 'text' => '']],
        ])->assertRedirect();

        $this->get(route('about'))
            ->assertSee('Nueva misión de prueba')
            ->assertSee('Honestidad')
            ->assertDontSee('Calidad sin pretextos')
            ->assertDontSee('Nuestra historia en fechas');
    }

    public function test_boxes_per_pallet_is_calculated_from_box_and_pallet_sizes(): void
    {
        // Caja 33 × 24 × 22 cm en tarima 120 × 100, alto útil 165 cm: 15 por cama × 7 camas = 105.
        $product = Product::where('sku', 'YF-01')->first();
        $this->assertSame(105, \App\Services\Shipping::boxesPerPallet($product));

        // El peso máximo limita: 1000 kg / 22 kg = 45, pero por medidas caben 40.
        $this->assertSame(40, \App\Services\Shipping::boxesPerPallet(Product::where('sku', 'YF-03')->first()));

        $product->boxes_per_pallet = 90;
        $this->assertSame(90, \App\Services\Shipping::boxesPerPallet($product));
    }

    public function test_freight_is_charged_per_pallet_by_state(): void
    {
        // 110 cajas de YF-01 (105 por tarima) = 2 tarimas a Campeche a domicilio ($2,800 c/u).
        $this->post(route('cart.add', Product::where('sku', 'YF-01')->first()), ['quantity' => 110]);

        $this->post(route('checkout.store'), $this->checkoutData([
            'delivery_method' => 'fletera_domicilio', 'destination_state' => 'Campeche',
            'destination_city' => 'Campeche', 'destination_zip' => '24000', 'address' => 'Calle 10',
        ]))->assertSessionHasNoErrors();

        $order = Order::firstOrFail();
        $this->assertSame(OrderStatus::Nuevo, $order->status);
        $this->assertEquals(2, (float) $order->pallets);
        $this->assertEquals(5600, (float) $order->shipping);
        $this->assertEquals((float) $order->subtotal + 5600, (float) $order->total);
        $this->assertEquals(825, (float) $order->total_weight_kg);
    }

    public function test_minimum_charge_and_states_without_rate(): void
    {
        $product = Product::where('sku', 'VF-01')->first();
        $this->post(route('cart.add', $product), ['quantity' => 2]);

        // Yucatán ocurre: 1 tarima × $900 = $900 (mínimo $600 no aplica).
        $quote = \App\Services\Shipping::quote(app(\App\Services\Cart::class)->lines(), 'Yucatán', 'fletera_ocurre');
        $this->assertEquals(900, $quote->price);

        // Jalisco no tiene tarifa: queda por cotizar.
        $this->post(route('checkout.store'), $this->checkoutData([
            'delivery_method' => 'fletera_ocurre', 'destination_state' => 'Jalisco',
            'destination_city' => 'Guadalajara', 'destination_zip' => '44100',
        ]))->assertSessionHasNoErrors();
        $this->assertSame(OrderStatus::CotizarFlete, Order::firstOrFail()->status);
        $this->assertNull(Order::firstOrFail()->shipping);
    }

    public function test_admin_manages_shipping_rates_and_pallet(): void
    {
        $admin = User::where('is_admin', true)->first();
        $this->actingAs($admin)->get(route('admin.shipping.index'))->assertOk()->assertSee('Cajas por tarima')->assertSee('105');

        $rate = \App\Models\ShippingRate::where('state', 'Jalisco')->first();
        $this->actingAs($admin)->get(route('admin.shipping.edit', $rate))->assertOk();
        $this->actingAs($admin)->put(route('admin.shipping.update', $rate), [
            'is_active' => '1', 'price_home_per_pallet' => '4500', 'price_ocurre_per_pallet' => '', 'carrier' => 'Castores',
        ])->assertRedirect(route('admin.shipping.index'));
        $this->assertEquals(4500, (float) $rate->fresh()->price_home_per_pallet);
        $this->assertNull($rate->fresh()->price_ocurre_per_pallet);

        $this->actingAs($admin)->put(route('admin.shipping.pallet'), [
            'pallet_length_cm' => 120, 'pallet_width_cm' => 100, 'pallet_base_height_cm' => 15,
            'pallet_max_height_cm' => 125, 'pallet_max_weight_kg' => 1000,
        ])->assertRedirect();
        // Alto útil 110 cm: 15 por cama × 5 camas = 75.
        $this->assertSame(75, \App\Services\Shipping::boxesPerPallet(Product::where('sku', 'YF-01')->first()));
    }

    public function test_customer_sends_a_quote_request_and_admin_replies(): void
    {
        \App\Models\Setting::put(['orders_email' => 'ventas@biofema.test']);
        $product = Product::first();

        $this->get(route('inquiries.create', ['tipo' => 'cotizacion', 'producto' => $product->id]))->assertOk();
        $this->get('/')->assertSee('¿Preguntas o cotización?');

        $this->from('/')->post(route('inquiries.store'), [
            'origin' => 'widget', 'type' => 'cotizacion', 'name' => 'Ana López', 'email' => 'ana@example.com',
            'phone' => '9991112233', 'product_id' => $product->id, 'boxes' => 50, 'destination' => 'Mérida, Yucatán',
            'message' => 'Hola, ¿me pueden dar mejor precio por 50 cajas?',
        ])->assertRedirect('/')->assertSessionHas('inquiry_sent');

        $inquiry = \App\Models\Inquiry::firstOrFail();
        $this->assertSame('nueva', $inquiry->status);
        Mail::assertSent(\App\Mail\InquiryReceived::class, fn ($m) => $m->hasTo('ventas@biofema.test') && $m->hasReplyTo('ana@example.com'));

        $admin = User::where('is_admin', true)->first();
        $this->actingAs($admin)->get(route('admin.inquiries.index'))->assertOk()->assertSee('Ana López');
        $this->actingAs($admin)->get(route('admin.inquiries.show', $inquiry))->assertOk()->assertSee('50');

        $this->actingAs($admin)->post(route('admin.inquiries.reply', $inquiry), ['reply' => 'Claro, te damos 10% de descuento.'])
            ->assertRedirect(route('admin.inquiries.show', $inquiry));
        $this->assertSame('respondida', $inquiry->fresh()->status);
        Mail::assertSent(\App\Mail\InquiryReply::class, fn ($m) => $m->hasTo('ana@example.com'));

        $this->actingAs($admin)->get(route('admin.inquiries.index', ['estado' => 'respondida']))->assertSee('Ana López');
        $this->actingAs($admin)->get(route('admin.inquiries.index'))->assertDontSee('Ana López');
    }

    public function test_inquiry_validation_and_spam_trap(): void
    {
        $this->post(route('inquiries.store'), ['type' => 'pregunta', 'name' => '', 'email' => 'x', 'message' => ''])
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->post(route('inquiries.store'), [
            'type' => 'pregunta', 'name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'Spam spam', 'website' => 'http://spam',
        ])->assertSessionHas('inquiry_sent');
        $this->assertSame(0, \App\Models\Inquiry::count());
    }
}
