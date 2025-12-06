<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maquinas', function (Blueprint $table) {

            // codigo
            if (Schema::hasColumn('maquinas', 'codigo')) {
                $table->string('codigo')->default('PENDIENTE')->change();
            }

            // puerto_app
            if (Schema::hasColumn('maquinas', 'puerto_app')) {
                $table->integer('puerto_app')->default(3000)->change();
            }

            // estado (por si acaso)
            if (Schema::hasColumn('maquinas', 'estado')) {
                $table->enum('estado', ['iniciando','activa','terminada','expirada'])
                      ->default('iniciando')
                      ->change();
            }

            // fecha_inicio y fecha_fin pueden ser null
            if (Schema::hasColumn('maquinas', 'fecha_inicio')) {
                $table->timestamp('fecha_inicio')->nullable()->change();
            }
            if (Schema::hasColumn('maquinas', 'fecha_fin')) {
                $table->timestamp('fecha_fin')->nullable()->change();
            }
        });
    }

    public function down(): void {}
};