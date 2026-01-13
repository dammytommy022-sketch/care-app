<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('care_logs', function (Blueprint $table) {
            $table->foreignId('task_id')
                ->nullable()
                ->after('resident_id')
                ->constrained()
                ->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('care_logs', function (Blueprint $table) {
            $table->dropForeign(['task_id']);
            $table->dropColumn('task_id');
        });
    }

};
