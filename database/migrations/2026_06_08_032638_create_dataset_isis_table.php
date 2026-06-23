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
        Schema::create('dataset_isis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dataset_tahunan_id')
                ->constrained('dataset_tahunans')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->json('row_data');

            $table->unsignedInteger('urutan')
                ->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dataset_isis');
    }
};
