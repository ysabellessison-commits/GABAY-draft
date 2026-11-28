<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mental_health_resources', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20); // Professional or Institute
            $table->string('name', 150);
            $table->string('specialty', 150)->nullable();
            $table->string('contact', 150)->nullable();
            $table->string('address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mental_health_resources');
    }
};
