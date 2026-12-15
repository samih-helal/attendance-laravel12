<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('exam_type'); // quiz | midterm | final
            $table->date('exam_date');
            $table->time('exam_time');
            $table->unsignedInteger('duration'); // minutes
            $table->unsignedInteger('max_score');
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('section_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->index('exam_date');
            $table->index(['course_id', 'section_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
