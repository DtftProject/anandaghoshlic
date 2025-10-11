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
        Schema::table('erp_registration_details', function (Blueprint $table) {
            $table->boolean('status')->default(true)->after('reg_no_of_compostable_biodegradable_plastic');
        });
    }

    public function down(): void
    {
        Schema::table('erp_registration_details', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
