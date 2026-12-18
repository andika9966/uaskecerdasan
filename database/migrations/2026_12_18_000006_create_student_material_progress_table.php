<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('student_material_progress', function (Blueprint $table) {
            $table->id();
            $table->string('student_name', 80);
            $table->string('student_class', 30);
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['student_name', 'student_class', 'material_id'], 'student_material_progress_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_material_progress');
    }
};
