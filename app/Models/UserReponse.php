<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserReponse extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','question_id','Reponse_id','texte','points_obtenus'];
}
