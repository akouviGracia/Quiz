<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Phase extends Model
{
    use HasFactory;
    protected $fillable = ['titre','description','ordre','actif'];

    public function themes() { return $this->hasMany(Theme::class); }
}
