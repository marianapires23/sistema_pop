<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Training;
use App\Models\Sector;


class TrainingController extends Controller
{
    public function create()
    {
        $setores = Sector::orderBy('nome_setor', 'asc')->get();


   
        $pops = Training::select('codigo_pop')
            ->whereNotNull('codigo_pop')
            ->distinct()
            ->get();


        return view('pops.cadastro_colaboradores', compact('pops', 'setores'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'colaborador' => 'required|string',
            'cd_setor'    => 'required',
            'status'      => 'required',
            'nome_setor'  => 'string',
            'cargo'       => 'required|string',
        ]);


        // No método store
        $request->validate([
            'data_de_integracao' => 'required|date',
            'prazo_de_integracao' => 'required|date|after:data_de_integracao',
        ]);


        $setor = Sector::where('cd_setor', $request->cd_setor)->first();


        $listaPops = Training::select('codigo_pop', 'cargo')
            ->whereNotNull('codigo_pop')
            ->distinct()
            ->get();


        foreach ($listaPops as $item) {
            Training::create([
                'colaborador'         => $request->colaborador,
                'codigo_pop'          => $item->codigo_pop,
                'cargo'               => $request->cargo,
                'cd_setor'            => $request->cd_setor,
                'nome_setor'          => $setor->nome_setor,
                'data_de_integracao'  => $request->data_de_integracao,
                'prazo_de_integracao' => $request->prazo_de_integracao,
                'status'              => $request->status,
            ]);
        }


        return redirect()->route('trainings.create')->with('success', 'Cadastrado!');
    }


    public function search(Request $request)
    {
        // 1. Iniciamos a Query básica trazendo o relacionamento com setores
        $query = Training::with('sector');


        // 2. Aplicamos os filtros APENAS se o usuário preencheu os campos
        if ($request->filled('colaborador')) {
            $query->where('colaborador', 'LIKE', '%' . $request->colaborador . '%');
        }


        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }


        if ($request->filled('cargo')) {
            $query->where('cargo', 'LIKE', '%' . $request->cargo . '%');
        }


        // 3. Executa a busca. Se não houver filtros, ->get() trará TUDO do banco automaticamente
        $trainings = $query->get();


        // 4. Agrupa os resultados por colaborador e limpa os POPs duplicados
        $grouped = $trainings->groupBy('colaborador');
        $trainingsGrouped = $grouped->map(function ($items) {
            return $items->unique('codigo_pop');
        });


        // 5. Carrega a lista de status únicos para alimentar o select do filtro
        $statuses = Training::select('status')
            ->whereNotNull('status')
            ->distinct()
            ->orderBy('status', 'asc')
            ->get();


        // Retorna sempre para a mesma view com os dados (sejam filtrados ou completos)
        return view('pops.consultar_colaboradores', [
            'trainingsGrouped' => $trainingsGrouped,
            'statuses'         => $statuses
        ]);
    }


    public function result(Request $request)
    {
        $request->validate([
            'colaborador' => 'nullable|string',
            'status'      => 'nullable|string',
            'cargo'       => 'nullable|string',
        ]);


        $query = Training::with('sector');


        if ($request->filled('colaborador')) {
            $query->where('colaborador', 'LIKE', '%' . $request->colaborador . '%');
        }


        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }


        if ($request->filled('cargo')) {
            $query->where('cargo', 'LIKE', '%' . $request->cargo . '%');
        }


        $trainings = $query->get();


       
        $grouped = $trainings->groupBy('colaborador');


     
        $trainingsGrouped = $grouped->map(function ($items) {
            return $items->unique('codigo_pop');
        });


     
        $statuses = Training::select('status')
            ->whereNotNull('status')
            ->distinct()
            ->orderBy('status', 'asc')
            ->get();


       
        return view('pops.consultar_colaboradores', [
            'trainingsGrouped' => $trainingsGrouped,
            'statuses'         => $statuses
        ]);
    }  
}
