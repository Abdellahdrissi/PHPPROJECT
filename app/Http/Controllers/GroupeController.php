<?php

namespace App\Http\Controllers;

use App\Models\Groupe;
use Illuminate\Http\Request;

class GroupeController extends Controller
{
    public function index()
    {
        $groupes = Groupe::all();
        return view('groupes.index', compact('groupes'));
    }

    public function create()
    {
        return view('groupes.create');
    }

    public function store(Request $request)
    {
        Groupe::create(['nom' => $request->nom]);
        return redirect('/groupes');
    }

    public function destroy($id)
    {
        Groupe::destroy($id);
        return redirect('/groupes');
    }
}
