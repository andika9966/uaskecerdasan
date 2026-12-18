<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Material extends Model { protected $fillable = ['title','slug','category','level','duration_minutes','summary','content','icon','color']; }
