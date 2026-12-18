<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class QuizAttempt extends Model { protected $fillable = ['student_name','student_class','score','duration_seconds','correct_count','wrong_count','topic_scores','prediction_category','recommendation']; protected $casts = ['score'=>'integer','duration_seconds'=>'integer','correct_count'=>'integer','wrong_count'=>'integer','topic_scores'=>'array']; }
