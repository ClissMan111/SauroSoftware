<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('version');
            $table->text('descripcion');
            $table->enum('categoria', ['software', 'updates', 'docs', 'tools']);
            $table->string('icono')->default('fas fa-file');
            $table->string('tamanio')->nullable();        // "124 MB"
            $table->string('archivo_url')->nullable();    // ruta real o externa
            $table->boolean('activo')->default(true);
            $table->date('fecha_publicacion')->nullable();
            $table->unsignedBigInteger('descargas_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('downloads');
    }
};
