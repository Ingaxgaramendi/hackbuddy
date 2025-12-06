<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SIMULACIONES
        Schema::table('simulaciones', function (Blueprint $table) {
            if (!Schema::hasColumn('simulaciones', 'slug')) {
                $table->string('slug')->unique()->after('titulo');
            }

            if (!Schema::hasColumn('simulaciones', 'tipo')) {
                $table->enum('tipo', ['educativa','ofensiva','defensiva'])
                      ->default('educativa')
                      ->after('slug');
            }
        });

        // MAQUINAS
        Schema::table('maquinas', function (Blueprint $table) {

            if (!Schema::hasColumn('maquinas', 'codigo')) {
                $table->string('codigo')->after('id');
            }

            $table->enum('estado', ['iniciando','activa','terminada','expirada'])
                  ->default('iniciando')
                  ->change();

            if (!Schema::hasColumn('maquinas', 'puerto_app')) {
                $table->integer('puerto_app')->default(3000)->after('puerto');
            }
        });
    }

    public function down(): void
    {
        //
    }
};