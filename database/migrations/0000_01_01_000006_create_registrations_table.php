<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id('registration_id');
            $table->foreignId('student_id')->constrained('students', 'student_id')->cascadeOnDelete();
            $table->foreignId('school_year_id')->constrained('school_years', 'school_year_id')->cascadeOnDelete();
            $table->unsignedTinyInteger('grade_level');
            $table->string('track', 64);
            $table->string('strand', 64);
            $table->string('student_type', 32); // fresh, transferee, returning
            $table->string('status', 32)->default('pending'); // pending, approved, rejected, for_revision
            $table->boolean('is_active')->default(true);
            $table->foreignId('carried_from_school_year_id')->nullable()->constrained('school_years', 'school_year_id')->nullOnDelete();
            $table->timestamps();

            $table->index(['student_id', 'is_active']);
            $table->index(['school_year_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
