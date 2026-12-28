<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('PDomicilio', function (Blueprint $table) {
            $table->timestamp('asignado_at')->nullable()->after('status_reparto');
            $table->timestamp('salida_at')->nullable()->after('asignado_at');
            $table->timestamp('entregado_at')->nullable()->after('salida_at');
        });
    }

    public function down(): void
    {
        Schema::table('PDomicilio', function (Blueprint $table) {
            $table->dropColumn(['asignado_at', 'salida_at', 'entregado_at']);
        });
    }
};
