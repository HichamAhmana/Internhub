<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('role');
            $table->string('city')->nullable()->after('phone');
            $table->string('education')->nullable()->after('city');
            $table->text('skills')->nullable()->after('education');
            $table->string('github_url')->nullable()->after('skills');
            $table->string('linkedin_url')->nullable()->after('github_url');
            $table->boolean('has_onboarded')->default(false)->after('linkedin_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'city',
                'education',
                'skills',
                'github_url',
                'linkedin_url',
                'has_onboarded',
            ]);
        });
    }
};
