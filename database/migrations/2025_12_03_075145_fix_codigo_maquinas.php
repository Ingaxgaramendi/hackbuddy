<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maquinas', function (Blueprint $table) {

            // Si la columna no existe, la creamos
            if (!Schema::hasColumn('maquinas', 'codigo')) {
                $table->string('codigo')->default('PENDIENTE')->after('id');
            }

            // Si sí existe pero NO tiene default, lo corregimos
            $table->string('codigo')->default('PENDIENTE')->change();
        });
    }

    public function down(): void
    {
        //
    }
};
