<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resumes', function (Blueprint $table) {
            $table->index('user_id', 'resumes_user_id_idx');
            $table->dropUnique('resumes_user_id_unique');
            $table->string('title', 120)->default('Primary Resume')->after('user_id');
            $table->boolean('is_default')->default(true)->after('title');
        });

        Schema::create('resume_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_id')->constrained('resumes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('version_label', 120);
            $table->json('snapshot');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resume_versions');
        Schema::table('resumes', function (Blueprint $table) {
            $table->dropColumn(['title', 'is_default']);
            $table->unique('user_id', 'resumes_user_id_unique');
            $table->dropIndex('resumes_user_id_idx');
        });
    }
};
