<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resumes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('uploaded_file_path')->nullable();
            $table->string('uploaded_file_name')->nullable();
            $table->string('uploaded_file_type', 20)->nullable();
            $table->unsignedBigInteger('uploaded_file_size')->nullable();
            $table->string('template', 40)->default('classic');
            $table->string('font_family', 60)->default('DejaVu Sans');
            $table->unsignedTinyInteger('font_size')->default(11);
            $table->string('primary_color', 20)->default('#149ddd');
            $table->boolean('show_photo')->default(true);
            $table->boolean('show_download_button')->default(true);
            $table->string('public_resume_source', 20)->default('generated');
            $table->text('custom_summary')->nullable();
            $table->string('languages')->nullable();
            $table->json('visible_sections')->nullable();
            $table->json('section_order')->nullable();
            $table->timestamp('last_generated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resumes');
    }
};
