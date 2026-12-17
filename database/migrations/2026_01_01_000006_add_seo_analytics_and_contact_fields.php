<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->string('meta_title')->nullable()->after('font_family');
            $table->string('meta_description', 320)->nullable()->after('meta_title');
            $table->string('og_image')->nullable()->after('meta_description');
            $table->string('custom_domain')->nullable()->after('og_image');
            $table->unsignedBigInteger('resume_downloads_count')->default(0)->after('views_count');
        });

        Schema::table('portfolio_views', function (Blueprint $table) {
            $table->string('referrer', 255)->nullable()->after('user_agent');
            $table->string('section_viewed', 60)->nullable()->after('referrer');
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('status', 30)->default('new')->after('is_read');
            $table->text('notes')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn(['status', 'notes']);
        });
        Schema::table('portfolio_views', function (Blueprint $table) {
            $table->dropColumn(['referrer', 'section_viewed']);
        });
        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropColumn(['meta_title', 'meta_description', 'og_image', 'custom_domain', 'resume_downloads_count']);
        });
    }
};
