<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Theme;
use App\Models\Phase;
use App\Models\User;
use App\Models\UserReponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function userPoints(User $user) {
        $sum = UserReponse::where('user_id', $user->id)->sum('points_obtenus');
        $sum = UserReponse::where('user_id', $user->id)->sum('points_obtenus');
    }

    public function themeStats(Theme $theme) {
        $questions = $theme->questions()->pluck('id');
        $total = UserReponse::whereIn('question_id',$questions)->count();
        $total = UserReponse::whereIn('question_id',$questions)->count();
        $avg = UserReponse::whereIn('question_id',$questions)->avg('points_obtenus');
    }

    public function phaseStats(Phase $phase) {
        $themes = $phase->themes()->pluck('id');
        $questions = DB::table('questions')->whereIn('theme_id',$themes)->pluck('id');
        $total = UserReponse::whereIn('question_id',$questions)->count();
        $avg = UserReponse::whereIn('question_id',$questions)->avg('points_obtenus');
        return response()->json(['phase_id'=>$phase->id,'responses'=>$total,'avg_points'=>$avg]);
    }

    public function leaderboard(Request $r) {
        $limit = $r->get('limit', 10);
        $items = User::select('users.id','users.name', DB::raw('COALESCE(SUM(user_Reponses.points_obtenus),0) as points'))
            ->leftJoin('user_Reponses','users.id','=','user_Reponses.user_id')
            ->groupBy('users.id','users.name')
            ->orderByDesc('points')
            ->limit($limit)
            ->get();
        return $items;
    }
}
