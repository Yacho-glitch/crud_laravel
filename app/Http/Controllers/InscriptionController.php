<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use App\Models\Module;
use App\Models\Stagiaire;
use Illuminate\Http\Request;

class InscriptionController extends Controller {
    public function index() {
        $inscriptions = Inscription::with(['stagiaire', 'module'])->get();
        return view('inscriptions.index', compact('inscriptions'));
    }

    public function create() {
        $stagiaires = Stagiaire::all();
        $modules = Module::all();
        return view('inscriptions.create', compact('stagiaires', 'modules'));
    }

    public function store(Request $request) {
        Inscription::create([
            'stagiaire_id' => $request->stagiaire_id,
            'module_id' => $request->module_id,
            'dateInscription' => now()
        ]);
        return redirect('/inscriptions');
    }
}
