<?php

use App\Models\Reponse;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserReponsesTable extends Migration
{
    public function up()
    {
        Schema::create('user_Reponses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->foreignIdFor(Reponse::class);
            $table->text('texte')->nullable();
            $table->integer('points_obtenus')->default(0);
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('user_Reponses'); }
}
