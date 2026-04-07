<?php

namespace App\Http\Controllers;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller {
    public function index() {
        $modules = Module::all();
        return view('modules.index', compact('modules'));
    }

    public function create() {
        return view('modules.create');
    }

    public function store(Request $request) {
        Module::create($request->all());
        return redirect('/modules');
    }

    public function edit($id) {
        $module = Module::find($id);
        return view('modules.edit', compact('module'));
    }

    public function update(Request $request, $id) {
        $md = Module::find($id);
        $md->update($request->all());
        return redirect('/modules');
    }

    public function destroy($id) {
        Module::destroy($id);
        return redirect('/modules');
    }
}
