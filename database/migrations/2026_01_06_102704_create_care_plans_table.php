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
        Schema::create('care_plans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('resident_id')
                ->constrained()
                ->cascadeOnDelete();

            // SECTIONED JSON
            $table->json('plan_info')->nullable();       // title, goal, overview
            $table->json('health_info')->nullable();     // medications, conditions
            $table->json('risk_info')->nullable();       // risk assessments
            $table->json('review_info')->nullable();     // review_date, reviewer
            $table->json('documents')->nullable();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('care_plans');
    }
};
