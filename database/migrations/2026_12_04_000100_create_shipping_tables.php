<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Medidas y peso de cada caja: con esto se calcula cuántas caben en una tarima.
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('box_length_cm', 8, 2)->nullable()->after('rolls_per_box');
            $table->decimal('box_width_cm', 8, 2)->nullable()->after('box_length_cm');
            $table->decimal('box_height_cm', 8, 2)->nullable()->after('box_width_cm');
            $table->decimal('box_weight_kg', 8, 2)->nullable()->after('box_height_cm');
            $table->unsignedInteger('boxes_per_pallet')->nullable()->after('box_weight_kg'); // si se llena, manda sobre el cálculo
        });

        // Tarifas de flete por estado.
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->string('state')->unique();
            $table->boolean('is_active')->default(false);
            $table->decimal('price_home_per_pallet', 10, 2)->nullable();   // fletera a domicilio
            $table->decimal('price_ocurre_per_pallet', 10, 2)->nullable(); // fletera ocurre
            $table->decimal('min_charge', 10, 2)->nullable();              // cobro mínimo por envío
            $table->string('carrier')->nullable();
            $table->string('delivery_days')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('destination_state')->nullable()->after('delivery_method');
            $table->decimal('pallets', 8, 2)->nullable()->after('address');
            $table->decimal('total_weight_kg', 10, 2)->nullable()->after('pallets');
        });
    }

    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn(['destination_state', 'pallets', 'total_weight_kg']));
        Schema::dropIfExists('shipping_rates');
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn(['box_length_cm', 'box_width_cm', 'box_height_cm', 'box_weight_kg', 'boxes_per_pallet']));
    }
};
