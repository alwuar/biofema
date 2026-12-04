<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Preguntas y solicitudes de cotización que llegan desde la tienda.
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('pregunta');   // pregunta | cotizacion
            $table->string('status')->default('nueva');    // nueva | en_proceso | respondida | cerrada
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('company')->nullable();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('boxes')->nullable();
            $table->string('destination')->nullable();
            $table->text('message');
            $table->text('reply')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
