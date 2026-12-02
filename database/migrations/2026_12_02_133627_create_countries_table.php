<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->char('iso_code', 2)->unique();
            $table->string('capital');
            $table->string('eu_status')->index();
            $table->unsignedSmallInteger('eu_accession_year')->nullable();
            $table->unsignedBigInteger('population');
            $table->unsignedInteger('area_km2');
            $table->unsignedInteger('gdp_per_capita_eur');
            $table->char('currency_code', 3);
            $table->boolean('is_euro_area')->default(false);
            $table->boolean('is_schengen')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
