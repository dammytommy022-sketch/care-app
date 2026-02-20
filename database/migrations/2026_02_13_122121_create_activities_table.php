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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('resident_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('activity_type');

            $table->dateTime('activity_time');

            $table->string('meal_type')->nullable();
            $table->string('meal_intake')->nullable();

            $table->string('bathing_type')->nullable();
            $table->string('toileting_type')->nullable();

            $table->string('medication_name')->nullable();
            $table->string('medication_dosage')->nullable();
            $table->string('medication_route')->nullable();

            $table->string('behavior_type')->nullable();
            $table->string('mood')->nullable();

            $table->string('assistance_level')->nullable();

            $table->text('notes')->nullable();

            $table->string('staff_name')->nullable();

            $table->integer('duration_minutes')->nullable();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
