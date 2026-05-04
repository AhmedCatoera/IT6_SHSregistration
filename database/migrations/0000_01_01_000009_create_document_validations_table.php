<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_validations', function (Blueprint $table) {
            $table->id('validation_id');
            $table->foreignId('document_id')->constrained('documents', 'document_id')->cascadeOnDelete();
            $table->foreignId('validated_by')->nullable()->constrained('employees', 'employee_id')->nullOnDelete();
            $table->string('status', 32)->default('pending'); // pending, approved, rejected, resubmit
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index(['document_id', 'validation_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_validations');
    }
};
