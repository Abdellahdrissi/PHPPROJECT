<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    public function index()
    {
        $salles = Salle::all();
        return view('salles.index', compact('salles'));
    }

    public function create()
    {
        return view('salles.create');
    }

    public function store(Request $request)
    {
        Salle::create([
            'nom' => $request->nom,
            'capacite' => $request->capacite
        ]);

        return redirect('/salles');
    }

    public function destroy($id)
    {
        Salle::destroy($id);
        return redirect('/salles');
    }
}
