<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;
    protected $fillable = ['theme_id','texte','type','points',];

    public function theme() { return $this->belongsTo(Theme::class); }
    public function Reponses() { return $this->hasMany(Reponse::class); }
}
