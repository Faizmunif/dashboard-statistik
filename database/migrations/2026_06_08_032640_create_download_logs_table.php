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
        Schema::create('download_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dataset_tahunan_id')
                ->constrained('dataset_tahunans')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('ip_address')
                ->nullable();

            $table->text('user_agent')
                ->nullable();

            $table->timestamp('downloaded_at');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('download_logs');
    }
};
