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
        Schema::table('freight_charges', function (Blueprint $table) {
            $table->dropColumn('destination');
            $table->dropColumn('charge');
            $table->decimal('usvi_charge')->default(0);
            $table->decimal('bvi_charge')->default(0);
            $table->decimal('st_maarten')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('freight_charges', function (Blueprint $table) {
            $table->string('destination');
            $table->string('charge');
            $table->dropColumn('usvi_charge');
            $table->dropColumn('bvi_charge');
            $table->dropColumn('st_maarten');
        });
    }
};
