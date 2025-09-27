<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReponsesTable extends Migration
{
    public function up()
    {
        Schema::create('Reponses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->text('texte');
            $table->boolean('is_correct')->default(false);
            $table->integer('points')->nullable();
            $table->integer('ordre')->default(0);
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('Reponses');
    }
}
