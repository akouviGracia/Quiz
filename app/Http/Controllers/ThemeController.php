<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Theme;
use Illuminate\Routing\Controller;

class ThemeController extends Controller
{
    public function index(Request $r)
    {
        $q = Theme::query();
        if ($r->has('phase_id')) $q->where('phase_id', $r->phase_id);
        return $q->orderBy('ordre')->get();
    }
    public function store(Request $r)
    {



        try {

            $r->validate([
                'phase_id' => 'required|exists:phases,id',
                'titre' => 'required',
                'description' => 'nullable',



            ]);
            return Theme::create($r->all());
        } catch (\Throwable $th) {
            return $th;
        }
    }
    public function show(Theme $theme)
    {
        return $theme;
    }
    public function update(Request $r, $id)
    {
        try {

            $r->validate([
                'phase_id' => 'required|exists:phases,id',
                'titre' => 'required',
                'description' => 'nullable',



            ]);
            $theme = Theme::find($id)->update($r->all());
        return $theme;
        } catch (\Throwable $th) {
            return $th;
        }
    }
    public function destroy(Theme $theme)
    {
        $theme->delete();
        return response()->noContent();
    }
}
