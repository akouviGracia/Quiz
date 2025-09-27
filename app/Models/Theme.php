<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Theme extends Model
{
    use HasFactory;
    protected $fillable = ['phase_id','titre','description','ordre','actif'];

    public function phase() { return $this->belongsTo(Phase::class); }
    public function questions() { return $this->hasMany(Question::class); }
}
