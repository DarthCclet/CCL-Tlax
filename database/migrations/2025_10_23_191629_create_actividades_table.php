<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 200);
            $table->text('descripcion');
            $table->string('ubicacion', 150);
            $table->date('fecha_evento');
            $table->string('fotografia', 255)->nullable()->comment('Ruta de la imagen');
            $table->string('video_url', 255)->nullable()->comment('URL de YouTube');
            $table->foreignId('categoria_id')
                ->constrained('categorias_actividades')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade')
                ->onUpdate('cascade')
                ->comment('Usuario que registró la actividad');
            $table->tinyInteger('status')->default(1)->comment('1=activo, 0=inactivo');
            $table->timestamps();

            $table->index(['categoria_id', 'status']);
            $table->index('fecha_evento');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};