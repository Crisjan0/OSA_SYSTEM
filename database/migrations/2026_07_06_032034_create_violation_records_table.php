<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('violation_records', function (Blueprint $table) {
            $table->id();
            $table->string('case_no')->unique();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->date('date_reported');
            $table->date('date_of_incident');
            $table->string('reporting_personnel');
            $table->string('office');
            $table->enum('violation_category', ['Academic', 'College']);
            $table->enum('violation_type', ['Minor', 'Major']);
            $table->string('specific_violation');
            $table->text('incident_details');
            $table->boolean('evidence_attached')->default(false);
            $table->string('witness')->nullable();
            $table->string('current_offense_number');
            $table->string('assigned_sanction');
            $table->date('hearing_schedule')->nullable();
            $table->string('decision')->nullable();
            $table->string('status')->default('New Case');
            $table->timestamps();

            $table->index(['student_id', 'violation_category', 'violation_type'], 'vr_stu_cat_type_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('violation_records');
    }
};
