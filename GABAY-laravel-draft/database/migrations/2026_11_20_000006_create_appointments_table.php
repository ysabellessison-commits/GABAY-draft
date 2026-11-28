<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('requester_type', 20); // Student, Teacher, Parent
            $table->string('requester_name', 150);
            $table->string('email', 150)->nullable();
            $table->string('student_no', 30)->nullable();
            $table->date('preferred_date')->index();
            $table->text('reason');
            $table->string('status', 20)->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
