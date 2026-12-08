<?php
use App\Enums\EstadoValidado;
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
       Schema::create('evidencias', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('estudiante_id');
            $table->unsignedBigInteger('tarea_id');
            $table->string('url');
            $table->text('descripcion');
            $table->enum('estado_validacion', array_column(EstadoValidado::cases(), 'value'))
              ->default(EstadoValidado::PENDIENTE->value);            
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evidencias');
    }
};
