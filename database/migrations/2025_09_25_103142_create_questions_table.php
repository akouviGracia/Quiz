<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuestionsTable extends Migration
{
    public function up()
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('theme_id')->constrained('themes')->cascadeOnDelete();
            $table->text('texte');
            $table->string('type'); // single|multi|text
            $table->integer('points')->default(0);
        
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('questions'); }
}
