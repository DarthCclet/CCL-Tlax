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
        Schema::table('documentos', function (Blueprint $table) {
            $table->string('articulo')->nullable()->after('categoria_id'); // Ej: "Art. 63"
            $table->string('fraccion')->nullable()->after('articulo');    // Ej: "Fracción IV"
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documentos', function (Blueprint $table) {
            $table->dropColumn(['articulo', 'fraccion']);
        });
    }
};
