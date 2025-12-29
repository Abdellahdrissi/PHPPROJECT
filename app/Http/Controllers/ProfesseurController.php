<?php

namespace App\Http\Controllers;

use App\Models\Professeur;
use Illuminate\Http\Request;

class ProfesseurController extends Controller
{
    // READ
    public function index()
    {
        $professeurs = Professeur::all();
        return view('professeurs.index', compact('professeurs'));
    }

    // CREATE (form)
    public function create()
    {
        return view('professeurs.create');
    }

    // CREATE (store)
    public function store(Request $request)
    {
        Professeur::create([
            'nom' => $request->nom,
            'email' => $request->email,
        ]);

        return redirect('/professeurs');
    }

    // UPDATE (form)
    public function edit($id)
    {
        $professeur = Professeur::findOrFail($id);
        return view('professeurs.edit', compact('professeur'));
    }

    // UPDATE (save)
    public function update(Request $request, $id)
    {
        $professeur = Professeur::findOrFail($id);
        $professeur->update($request->all());

        return redirect('/professeurs');
    }

    // DELETE
    public function destroy($id)
    {
        Professeur::destroy($id);
        return redirect('/professeurs');
    }
}
