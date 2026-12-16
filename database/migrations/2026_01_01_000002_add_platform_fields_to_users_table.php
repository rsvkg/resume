<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('name');
            $table->string('role')->default('user')->after('password');
            $table->boolean('is_active')->default(true)->after('role');
            $table->foreignId('plan_id')->nullable()->after('is_active')->constrained('subscription_plans')->nullOnDelete();
            $table->foreignId('selected_theme_id')->nullable()->after('plan_id')->constrained('themes')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('selected_theme_id');
            $table->dropConstrainedForeignId('plan_id');
            $table->dropColumn(['username', 'role', 'is_active']);
        });
    }
};
