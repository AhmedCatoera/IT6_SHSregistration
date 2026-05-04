<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_types', function (Blueprint $table) {
            $table->id('document_type_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('allowed_format', 255)->default('pdf,jpg,jpeg,png'); // comma-separated extensions
            $table->unsignedInteger('max_file_size')->default(5242880); // bytes, default 5MB
            $table->boolean('is_required')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_types');
    }
};
