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
        Schema::table('timetable_entries', function (Blueprint $table) {
            $table->dropUnique('timetable_entries_day_period_unique');

            $table->dropColumn(['day', 'period', 'title', 'room']);

            $table->foreignId('course_id')->constrained('courses');

            $table->unique('course_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('timetable_entries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('course_id');

            $table->smallInteger('day');
            $table->smallInteger('period');
            $table->string('title');
            $table->string('room')->nullable();

            $table->unique(['day', 'period']);
        });
    }
};
