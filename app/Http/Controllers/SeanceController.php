<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use App\Models\Professeur;
use App\Models\Groupe;
use App\Models\Salle;
use App\Models\Module;
use Illuminate\Http\Request;

class SeanceController extends Controller
{
    public function index()
    {
        $seances = Seance::all();
        return view('seances.index', compact('seances'));
    }

    public function create()
    {
        return view('seances.create', [
            'professeurs' => Professeur::all(),
            'groupes' => Groupe::all(),
            'salles' => Salle::all(),
            'modules' => Module::all(),
        ]);
    }

    public function store(Request $request)
    {
        // 🔴 DÉTECTION DES CONFLITS
        $conflit = Seance::where('date', $request->date)
            ->where('heure_debut', $request->heure_debut)
            ->where(function ($q) use ($request) {
                $q->where('professeur_id', $request->professeur_id)
                  ->orWhere('groupe_id', $request->groupe_id)
                  ->orWhere('salle_id', $request->salle_id);
            })
            ->exists();

        if ($conflit) {
            return redirect('/seances/create');
        }

        Seance::create($request->all());
        return redirect('/seances');
    }

    public function destroy($id)
    {
        Seance::destroy($id);
        return redirect('/seances');
    }
    public function emploiDuTemps()
    {
        $seances = \App\Models\Seance::all();
        return view('seances.emploi', compact('seances'));
    }
}