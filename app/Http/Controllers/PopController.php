<?php
namespace App\Http\Controllers;

use App\Models\Pop;
use App\Models\Sector;
use Illuminate\Http\Request;

class PopController extends Controller
{
    // Listagem e Consulta
    public function index(Request $request) {
        $query = Pop::query();

        // Filtro de busca por nome se houver
        if ($request->has('search')) {
            $query->where('Nome_POP', 'like', '%' . $request->search . '%');
        }

        $pops = $query->get();
        return view('pops.index', compact('pops'));

        // Busca todos os POPs carregando os dados do setor relacionado
    $pops = Pop::with('sector')->get(); 
    return view('pops.index', compact('pops'));
}
    

    // Tela de Cadastro
    public function create() {
        $setores = Sector::all();
        return view('pops.create', compact('setores'));
    }

    // Salvar no Banco
    public function store(Request $request) {
        Pop::create($request->all());
        return redirect()->route('pops.index')->with('success', 'POP cadastrado!');
    }
    // 1. Abre a tela de edição
    public function edit($id) {
    // O findOrFail dá 404 se não achar o cd_pop no banco
    $pop = Pop::findOrFail($id); 
    $setores = \App\Models\Sector::all(); 

    return view('pops.edit', compact('pop', 'setores'));
}

// 2. Salva as alterações
public function update(Request $request, $id) {
    $pop = Pop::findOrFail($id);
    
    // Atualiza todos os campos que vêm do formulário
    $pop->update($request->all());
    
    return redirect()->route('pops.index')->with('success', 'POP atualizado com sucesso!');
}


    // Modo Obsoleto (Em vez de deletar de verdade)
    public function makeObsolete($id) {
        $pop = Pop::findOrFail($id);
        $pop->update([
            'status' => 'Obsoleto',
            'Obsoleto_em' => now()
        ]);
        return redirect()->route('pops.index')->with('warning', 'POP marcado como obsoleto!');
    }
}