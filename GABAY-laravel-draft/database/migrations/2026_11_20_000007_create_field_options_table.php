<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('field_options', function (Blueprint $table) {
            $table->id();
            $table->string('group', 30); // course, diagnosis, referral_source
            $table->string('label', 100);
            $table->timestamps();
            $table->unique(['group', 'label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('field_options');
    }
};
