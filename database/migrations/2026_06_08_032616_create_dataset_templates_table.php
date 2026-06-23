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
        Schema::create('dataset_templates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dinas_id')
                ->constrained('dinas')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('nama_dataset');

            $table->text('deskripsi')
                ->nullable();

            $table->json('kolom_template');

            $table->string('template_file_path')
                ->nullable();

            $table->string('sumber_data')
                ->nullable();

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dataset_templates');
    }
};
