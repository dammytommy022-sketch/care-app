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
        Schema::create('tasks', function (Blueprint $table) {
        $table->id();

        $table->foreignId('resident_id')
            ->nullable()
            ->constrained()
            ->nullOnDelete();

        $table->foreignId('assigned_to')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        // CORE TASK INFO
        $table->json('task_info')->nullable();     // title, description
        $table->json('schedule_info')->nullable(); // due_date, due_time, frequency
        $table->json('meta_info')->nullable();     // priority, category, created_by
        $table->string('status')->default('pending'); // pending, completed, overdue   
        $table->timestamp('completed_at')->nullable();

        $table->timestamps();
    }); 

    } 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
