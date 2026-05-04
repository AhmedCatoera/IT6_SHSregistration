<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id('document_id');
            $table->foreignId('registration_id')->constrained('registrations', 'registration_id')->cascadeOnDelete();
            $table->foreignId('document_type_id')->constrained('document_types', 'document_type_id')->cascadeOnDelete();
            $table->string('file_path')->default('');
            $table->unsignedInteger('version_no')->default(1);
            $table->timestamps();

            $table->unique(['registration_id', 'document_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
