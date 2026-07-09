<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sanction_monitorings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('violation_record_id')->constrained()->cascadeOnDelete();
            $table->string('violation');
            $table->string('offense_number');
            $table->string('sanction');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('completion_status')->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sanction_monitorings');
    }
};
