<?php

namespace App\Http\Controllers;
use App\Models\Stagiaire;
use Illuminate\Http\Request;

class StagiaireController extends Controller {
    public function index() {
        $stagiaires = Stagiaire::all();
        return view('stagiaires.index', compact('stagiaires'));
    }

    public function create() {
        return view('stagiaires.create');
    }

    public function store(Request $request) {
        Stagiaire::create($request->all());
        return redirect('/stagiaires');
    }

    public function edit($id) {
        $stagiaire = Stagiaire::find($id);
        return view('stagiaires.edit', compact('stagiaire'));
    }

    public function update(Request $request, $id) {
        $stg = Stagiaire::find($id);
        $stg->update($request->all());
        return redirect('/stagiaires');
    }

    public function destroy($id) {
        Stagiaire::destroy($id);
        return redirect('/stagiaires');
    }
}
