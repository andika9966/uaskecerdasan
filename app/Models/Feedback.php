<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Feedback extends Model
{
    protected $table = 'feedbacks';

    protected $fillable = [
        'respondent_name', 'role', 'ease_rating', 'visual_rating', 'usefulness_rating',
        'comprehension_rating', 'reuse_rating', 'comments', 'age', 'gender',
        'used_digital_learning', 'experience_answers', 'sus_answers', 'sus_score',
        'usage_obstacles', 'feature_suggestions', 'other_suggestions', 'submission_token',
    ];

    protected function casts(): array
    {
        return [
            'ease_rating' => 'integer',
            'visual_rating' => 'integer',
            'usefulness_rating' => 'integer',
            'comprehension_rating' => 'integer',
            'reuse_rating' => 'integer',
            'age' => 'integer',
            'used_digital_learning' => 'boolean',
            'experience_answers' => 'array',
            'sus_answers' => 'array',
            'sus_score' => 'decimal:1',
        ];
    }
}
