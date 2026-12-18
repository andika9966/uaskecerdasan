<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Feedback extends Model { protected $table = 'feedbacks'; protected $fillable = ['respondent_name','role','ease_rating','visual_rating','usefulness_rating','comprehension_rating','reuse_rating','comments']; protected $casts = ['ease_rating'=>'integer','visual_rating'=>'integer','usefulness_rating'=>'integer','comprehension_rating'=>'integer','reuse_rating'=>'integer']; }
