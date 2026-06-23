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
        Schema::create('chart_configs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dataset_template_id')
                ->constrained('dataset_templates')
                ->cascadeOnDelete();

            $table->enum('chart_type', [
                'bar',
                'line',
                'pie',
                'area',
                'doughnut'
            ]);

            $table->enum('position', [
                'left',
                'right'
            ]);

            $table->string('sumbu_x');
            
            $table->string('sumbu_y')->nullable();

            $table->string('judul_chart');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chart_configs');
    }
};
