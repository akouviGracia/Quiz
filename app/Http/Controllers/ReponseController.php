<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Reponse;
use App\Models\Question;
use App\Models\User;

use App\Models\UserReponse;
use Illuminate\Routing\Controller;

class ReponseController extends Controller
{
    public function index(Request $r) {
        $q = Reponse::query();
        if ($r->has('question_id')) $q->where('question_id', $r->question_id);
        return $q->orderBy('ordre')->get();
    }

    public function store(Request $r) {
        $data = $r->validate(['question_id'=>'required|exists:questions,id','texte'=>'required','is_correct'=>'boolean','points'=>'nullable|integer','ordre'=>'nullable|integer']);
        return Reponse::create($data);
    }

    public function update(Request $r, Reponse $reponse) { $reponse->update($r->all()); return $reponse; }
    public function destroy(Reponse $reponse) { $reponse->delete(); return response()->noContent(); }

    // Submit a user's response to a question
    public function submitResponse(Request $r) {
        $data = $r->validate([
            'question_id' => 'required|exists:questions,id',
            'Reponse_id' => 'nullable|exists:Reponses,id',
            'text' => 'nullable|string',
        ]);

        $user = $r->user();
        $question = Question::findOrFail($data['question_id']);
        $points = 0;

        if (!empty($data['Reponse_id'])) {
            $reponse = Reponse::find($data['Reponse_id']);
            if ($reponse && $reponse->is_correct) $points = $Reponse->points ?? $question->points;
        } elseif (!empty($data['text'])) {
            // For text Reponses, evaluate later — store with 0 points by default
            $points = 0;
        }

        $ua = UserReponse::create([
            'user_id' => $user->id,
            'question_id' => $question->id,
            'Reponse_id' => $data['Reponse_id'] ?? null,
            'texte' => $data['text'] ?? null,
            'points_obtenus' => $points
        ]);

        return response()->json(['saved' => $ua, 'points' => $points]);
    }
}
