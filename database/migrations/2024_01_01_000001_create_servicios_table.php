<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('servicios', function (Blueprint $table) {
        $table->id();
        $table->string('codigo', 10)->unique();
        $table->string('nombre', 500);
        $table->decimal('precio', 8, 2);
        $table->boolean('estado')->default(true);
        $table->boolean('requiere_autorizacion')->default(false);
        $table->dateTime('create_at')->useCurrent();
        $table->dateTime('update_at')->nullable();
    });
}
};
