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
        Schema::create('role_categoria', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('role_id')
                  ->constrained('roles')
                  ->onDelete('cascade')
                  ->onUpdate('cascade')
                  ->comment('ID del rol');
            
            $table->foreignId('categoria_id')
                  ->constrained('categorias')
                  ->onDelete('cascade')
                  ->onUpdate('cascade')
                  ->comment('ID de la categoría');
            
            $table->boolean('puede_ver')->default(true)
                  ->comment('Permiso para visualizar la categoría');
            
            $table->boolean('puede_crear')->default(false)
                  ->comment('Permiso para crear documentos en la categoría');
            
            $table->boolean('puede_editar')->default(false)
                  ->comment('Permiso para editar documentos en la categoría');
            
            $table->boolean('puede_eliminar')->default(false)
                  ->comment('Permiso para eliminar documentos en la categoría');
            
            $table->timestamps();
            
            $table->unique(['role_id', 'categoria_id'], 'role_categoria_unique');
            
            $table->index('role_id');
            $table->index('categoria_id');
            $table->index(['role_id', 'puede_ver']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_categoria');
    }
};