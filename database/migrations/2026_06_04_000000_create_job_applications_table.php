<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 120);
            $table->string('email', 160);
            $table->string('phone', 30);
            $table->string('position', 120);
            $table->string('education', 120)->nullable();
            $table->string('experience', 120)->nullable();
            $table->string('portfolio_url')->nullable();
            $table->text('cover_letter')->nullable();
            $table->string('n8n_status', 30)->default('pending');
            $table->text('n8n_response')->nullable();
            $table->timestamp('n8n_sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
