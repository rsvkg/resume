<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->string('headline')->nullable();
            $table->string('typed_titles')->nullable();
            $table->text('short_bio')->nullable();
            $table->string('about_title')->nullable();
            $table->string('about_subtitle')->nullable();
            $table->text('about_description')->nullable();
            $table->text('resume_summary')->nullable();
            $table->string('birthday')->nullable();
            $table->string('age')->nullable();
            $table->string('degree')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('city')->nullable();
            $table->string('address')->nullable();
            $table->text('map_embed_url')->nullable();
            $table->string('profile_image')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('resume_pdf')->nullable();
            $table->string('primary_color', 20)->default('#149ddd');
            $table->string('secondary_color', 20)->default('#173b6c');
            $table->string('font_family', 60)->default('Open Sans');
            $table->boolean('is_published')->default(true);
            $table->unsignedBigInteger('views_count')->default(0);
            $table->boolean('show_facts')->default(true);
            $table->boolean('show_portfolio')->default(true);
            $table->boolean('show_services')->default(true);
            $table->boolean('show_certifications')->default(true);
            $table->boolean('show_awards')->default(true);
            $table->boolean('show_testimonials')->default(true);
            $table->boolean('show_contact_form')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
