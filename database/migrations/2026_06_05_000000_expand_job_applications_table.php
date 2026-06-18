<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->string('address', 255)->nullable()->after('phone');
            $table->string('nisn', 20)->nullable()->after('address');
            $table->text('work_experience')->nullable()->after('experience');
            $table->text('skills')->nullable()->after('work_experience');
            $table->string('expected_salary', 50)->nullable()->after('skills');
            $table->date('available_date')->nullable()->after('expected_salary');
        });
    }

    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropColumn(['address', 'nisn', 'work_experience', 'skills', 'expected_salary', 'available_date']);
        });
    }
};
