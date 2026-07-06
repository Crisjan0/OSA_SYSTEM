<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offense_matrices', function (Blueprint $table) {
            $table->id();
            $table->enum('category', ['Academic', 'College']);
            $table->enum('type', ['Minor', 'Major']);
            $table->string('offense_number');
            $table->string('sanction');
            $table->timestamps();

            $table->unique(['category', 'type', 'offense_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offense_matrices');
    }
};
