<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::table('simulaciones', function (Blueprint $table) {
        if (!Schema::hasColumn('simulaciones', 'docker_image')) {
            $table->string('docker_image')->nullable()->after('usa_vm');
        }
    });
}

public function down(): void
{
    Schema::table('simulaciones', function (Blueprint $table) {
        $table->dropColumn('docker_image');
    });
}

};