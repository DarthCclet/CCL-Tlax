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
        // Se agrega el status del usuario
        Schema::table('users', function (Blueprint $table) {
            $table->tinyInteger('status')->default(1)->after('imagen')
                  ->comment('1=activo, 0=inactivo');
        });

        // Se agrega la estructura jerárquica a categorias
        Schema::table('categorias', function (Blueprint $table) {
            // Eliminar el campo seccion para jerarquizar
            $table->dropUnique(['seccion']);
            $table->dropColumn('seccion');
            
            // Agregar campos para la jerarquía
            $table->string('slug', 120)->unique()->after('nombre');
            $table->foreignId('parent_id')->nullable()->after('slug')
                  ->constrained('categorias')
                  ->onDelete('cascade')
                  ->onUpdate('cascade')
                  ->comment('ID de la categoría padre');
            
            $table->integer('nivel')->default(0)->after('parent_id')
                  ->comment('Profundidad en el árbol (0=raíz)');
            
            $table->integer('orden')->default(0)->after('nivel')
                  ->comment('Orden de visualización');
            
            $table->tinyInteger('status')->default(1)->after('orden')
                  ->comment('1=activo, 0=inactivo');
            
            // Hacer descripcion nullable
            $table->text('descripcion')->nullable()->change();
            
            // Índices para optimizar consultas
            $table->index('parent_id');
            $table->index(['parent_id', 'orden']);
            $table->index('status');
        });

        // 3. Modificar tabla documentos - agregar campos adicionales
        Schema::table('documentos', function (Blueprint $table) {
            $table->string('mime_type', 100)->nullable()->after('archivo')
                  ->comment('Tipo MIME del archivo');
            
            $table->bigInteger('tamanio')->nullable()->after('mime_type')
                  ->comment('Tamaño en bytes');
            
            $table->string('version', 20)->default('1.0')->after('fecha')
                  ->comment('Versión del documento');
            
            $table->tinyInteger('status')->default(1)->after('descargas')
                  ->comment('1=activo, 0=inactivo');
            
            // descripcion nullable
            $table->text('descripcion')->nullable()->change();
            
            // soft deletes para eliminación lógica
            $table->softDeletes();
            
            // Índices
            $table->index('status');
            $table->index(['categoria_id', 'status']);
            $table->index('anio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir cambios en documentos
        Schema::table('documentos', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropIndex(['status']);
            $table->dropIndex(['categoria_id', 'status']);
            $table->dropIndex(['anio']);
            $table->dropColumn([
                'mime_type',
                'tamanio',
                'version',
                'descargas',
                'status'
            ]);
        });

        // Revertir cambios en categorias
        Schema::table('categorias', function (Blueprint $table) {
            $table->dropIndex(['parent_id']);
            $table->dropIndex(['parent_id', 'orden']);
            $table->dropIndex(['status']);
            $table->dropForeign(['parent_id']);
            $table->dropColumn([
                'slug',
                'parent_id',
                'nivel',
                'orden',
                'status'
            ]);
            
            // Restaurar campo seccion
            $table->string('seccion', 100)->unique()->after('id');
        });

        // Revertir cambios en users
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};