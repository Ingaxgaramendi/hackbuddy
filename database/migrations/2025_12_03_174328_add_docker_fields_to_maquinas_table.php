<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::table('maquinas', function (Blueprint $table) {
        if (!Schema::hasColumn('maquinas', 'nombre_container')) {
            $table->string('nombre_container')->nullable()->after('puerto_app');
        }

        if (!Schema::hasColumn('maquinas', 'url_acceso')) {
            $table->string('url_acceso')->nullable()->after('nombre_container');
        }
    });
}

public function down(): void
{
    Schema::table('maquinas', function (Blueprint $table) {
        $table->dropColumn(['nombre_container', 'url_acceso']);
    });
}

};