<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_no', 30)->unique();
            $table->string('full_name', 150);
            $table->string('course_year', 100)->nullable();
            $table->date('birthdate')->nullable();
            $table->string('sex', 10)->nullable();
            $table->string('contact_no', 30)->nullable();
            $table->string('address')->nullable();
            $table->string('guardian_name', 150)->nullable();
            $table->string('guardian_contact', 30)->nullable();
            $table->string('concern', 100)->nullable()->index();
            $table->text('family_background')->nullable();
            $table->text('current_conditions')->nullable();
            $table->text('career_info')->nullable();
            $table->date('date_visited')->nullable();
            $table->boolean('is_confidential')->default(false);
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
