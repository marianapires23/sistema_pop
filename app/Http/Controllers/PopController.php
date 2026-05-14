<?php

namespace App\Http\Controllers;

use App\Models\Pop;
use App\Models\Sector;
use Illuminate\Http\Request;

class PopController extends Controller
{
    /**
     * Tela de Consulta (Index)
     */
    public function index(Request $request) 
{
    $query = Pop::with('sector');

    // Só filtra se o usuário realmente preencheu o campo
    if ($request->filled('codigo')) {
        $query->where('codigo', 'like', '%' . trim($request->codigo) . '%');
    }
    
    if ($request->filled('cd_setor')) {
        $query->where('cd_setor', $request->cd_setor);
    }

    $pops = $query->get(); // Pega os resultados
    $setores = Sector::all(); // Pega os setores para o select

    return view('pops.index', compact('pops', 'setores'));
}
    public function create()
    {
        $setores = Sector::all();
        $pop = new Pop(); 
        return view('pops.create', compact('setores', 'pop'));
    }

    public function edit($id)
    {
        $pop = Pop::findOrFail($id); 
        $setores = Sector::all(); 
        return view('pops.create', compact('pop', 'setores'));
    }
    public function update(Request $request, $id)
{
    $pop = Pop::findOrFail($id);

    // Validação e atualização dos campos conforme seu banco
    $pop->update([
        'codigo' => $request->codigo,
        'descricao' => $request->descricao,
        'cd_setor' => $request->cd_setor,
        'status' => $request->status,
        'Proxima_Revisao' => $request->Proxima_Revisao,
    ]);

    return redirect()->route('pops.index')->with('success', 'POP atualizado com sucesso!');
}
}