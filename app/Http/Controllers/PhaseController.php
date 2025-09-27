<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Phase;
use Illuminate\Routing\Controller;

class PhaseController extends Controller
{
    public function index()
    {
        return Phase::all();
    }
    public function store(Request $r)
    {
       try {
         $r->validate([
            'titre' => 'required',
            'description' => 'nullable',
        ]);
        return Phase::create($r->all());
       } catch (\Throwable $th) {
        return $th;
       }
    }
    public function show(Phase $phase)
    {
        return $phase;
    }
    public function update(Request $r, $id)
    {
        try {
         $r->validate([
            'titre' => 'required',
            'description' => 'nullable',
        ]);
        return Phase::find($id)->update($r->all());
       } catch (\Throwable $th) {
        return $th;
       }
    }
    public function destroy($id)
    {
        try {
            Phase::find($id)->delete();
        return response()->noContent();
        } catch (\Throwable $th) {
           return $th;
        }
    }
}
