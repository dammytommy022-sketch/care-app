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
        Schema::create('staff_assignments', function (Blueprint $table) {
            $table->id();
 
            $table->foreignId('building_id')
                  ->constrained()
                  ->cascadeOnDelete();
 
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();
 
            $table->string('role_in_building')->nullable();
            $table->json('shift_info')->nullable(); // shift, start_time, end_time, days_of_week
            $table->boolean('is_active')->default(true);
 
            $table->timestamps();
 
            // One staff member can only be assigned once per building
            $table->unique(['building_id', 'user_id']);
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('staff_assignments');
    }
};
