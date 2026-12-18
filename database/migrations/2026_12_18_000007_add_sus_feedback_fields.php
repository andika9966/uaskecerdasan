<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('feedbacks', function (Blueprint $table) {
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('gender', 32)->nullable();
            $table->boolean('used_digital_learning')->nullable();
            $table->json('experience_answers')->nullable();
            $table->json('sus_answers')->nullable();
            $table->decimal('sus_score', 4, 1)->nullable();
            $table->text('usage_obstacles')->nullable();
            $table->text('feature_suggestions')->nullable();
            $table->text('other_suggestions')->nullable();
            $table->uuid('submission_token')->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('feedbacks', function (Blueprint $table) {
            $table->dropUnique(['submission_token']);
            $table->dropColumn([
                'age', 'gender', 'used_digital_learning', 'experience_answers',
                'sus_answers', 'sus_score', 'usage_obstacles',
                'feature_suggestions', 'other_suggestions', 'submission_token',
            ]);
        });
    }
};
