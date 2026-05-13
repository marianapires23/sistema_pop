<?php

namespace App\Http\Controllers;

use App\Models\Training;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
   
    public function index()
    {
        $query = Training::query();
        if ($request->has('search')) {
            $query->where('cd_treinamento', 'like', '%' . $request->search . '%');
        }

        $treinamentos = $query->get();
        return view('treinamentos.index', compact('treinamento'));

    $treinamentos = Training::with('training')->get(); 
    return view('treinamnetos.index', compact('treinamento'));
    }

    
    public function create()
    {
        $treinamentos = Training::all();
        return view('trainings.create', compact('treinamentos'));
    }

   
    public function store(Request $request)
    {
        Training::create($request->all());
        return redirect()->route('trainings.index')->with('success', 'TREINAMENTO cadastrado!');
    }

    public function show(Training $training)
    {
        
    }

  
    public function edit($id)
    {
        $treinamento = Training::findOrFail($id); 
        $treinamentos = \App\Models\Training::all(); 

    return view('trainings.edit', compact('treinamento', 'treinamentos'));
    }

    
    public function update(Request $request, $id )
    {
        $treinamento = Training::findOrFail($id);
        $treinamento->update($request->all());
    
    return redirect()->route('treinamentos.index')->with('success', 'TREINAMENTO atualizado com sucesso!');
    }

}
