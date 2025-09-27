<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Reponse;
use Illuminate\Routing\Controller;

class QuestionController extends Controller
{
    public function index(Request $r)
    {
        $q = Question::query();
        if ($r->has('theme_id')) $q->where('theme_id', $r->theme_id);
        return $q->orderBy('ordre')->paginate($r->get('limit', 20));
    }

    public function store(Request $r)
    {
         try {
            $r->validate([
            'theme_id' => 'required|exists:themes,id', 
            'texte' => 'required', 
            'type' => 'required', 
            'points' => 'required|integer',]);
        return Question::create($r->all());
         } catch (\Throwable $th) {
            return $th;
         }
    }

    public function show(Question $question)
    {
        return $question->load('Reponses');
    }
    public function update(Request $r, $id)
    {

        $r->validate([
            'theme_id' => 'required|exists:themes,id', 
            'texte' => 'required', 
            'type' => 'required', 
            'points' => 'required|integer',]);
        $question = Question::find($id)->update($r->all());
        return $question;
    }
    public function destroy(Question $question)
    {
        $question->delete();
        return response()->noContent();
    }
}
