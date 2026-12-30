<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Real client testimonials, added by the site owner from the admin panel.
 * The public "client voices" section shows only active rows.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('role', 200)->nullable();
            $table->string('company', 200)->nullable();
            $table->text('quote_ar')->nullable();
            $table->text('quote_en')->nullable();
            $table->string('photo_path')->nullable();
            $table->boolean('consent')->default(false);
            $table->integer('order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
