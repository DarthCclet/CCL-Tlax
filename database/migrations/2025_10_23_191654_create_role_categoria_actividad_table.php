<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('role_categoria_actividad', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')
                ->constrained('roles')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->foreignId('categoria_actividad_id')
                ->constrained('categorias_actividades')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->boolean('puede_ver')->default(true);
            $table->boolean('puede_crear')->default(false);
            $table->boolean('puede_editar')->default(false);
            $table->boolean('puede_eliminar')->default(false);
            $table->timestamps();

            $table->unique(['role_id', 'categoria_actividad_id'], 'role_cat_act_unique');
            $table->index('role_id');
            $table->index('categoria_actividad_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_categoria_actividad');
    }
};