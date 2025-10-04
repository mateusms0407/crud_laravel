<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarefas;
class tarefacontroller extends Controller
{

    public function index()
    {
        $tarefas = Tarefas::all();
        return view ("tarefas.index",compact("tarefas"));
    }


    public function create()
    {
        return view("tarefas.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        tarefas::create($request->all());
        return redirect()->route("tarefas.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tarefas = Tarefas::findOrFail($id);
        return view("tarefas.edit",compact("tarefas"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tarefas = Tarefas::findOrFail($id);

        $tarefas->update($request->all());

        return redirect()->route("tarefas.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tarefas = Tarefas::findOrFail($id);

        $tarefas->delete();

        return redirect()->route("tarefas.index");
    }
}
