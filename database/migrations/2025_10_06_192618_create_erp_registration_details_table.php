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
         Schema::create('erp_registration_details', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('packaging_material')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('epr_registration_number')->nullable();
            $table->string('category_of_plastic_packaging')->nullable();
            $table->string('thickness')->nullable();
            $table->string('reg_no_of_compostable_biodegradable_plastic')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('erp_registration_details');
    }
};
