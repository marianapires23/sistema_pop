<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de POPs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <a href="{{ route('pops.edit', $pop->cd_pop) }}" class="btn btn-sm btn-warning">Editar</a>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Consulta de POPs</h3>
            <a href="{{ route('pops.create') }}" class="btn btn-light">➕ Novo POP</a>
        </div>
        
        <div class="card-body">
            <form action="{{ route('pops.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Buscar por nome do POP..." value="{{ request('search') }}">
                    <button class="btn btn-outline-primary" type="submit">🔍 Consultar</button>
                </div>
            </form>

            <table class="table table-hover shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>Cód.</th>
                        <th>Nome do POP</th>
                        <th>Setor</th>
                        <th>Doc. Controle</th>
                        <th>Rev.</th>
                        <th>Status</th>
                        <th>Próxima Revisão</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pops as $pop)
                    <tr>
                        {{-- Use 'codigo' ou 'cd_pop' conforme seu banco --}}
                        <td>{{ $pop->codigo }}</td> 
                        <td><strong>{{ $pop->Nome_POP }}</strong></td>
                        <td>{{ $pop->sector->nome_setor ?? 'Não definido' }}</td>
                        <td>{{ $pop->controle_doc }}</td>
                        <td>{{ $pop->Revisao }}</td>
                        <td>
                            <span class="badge {{ $pop->status == 'Ativo' ? 'bg-success' : ($pop->status == 'Obsoleto' ? 'bg-danger' : 'bg-warning') }}">
                                {{ $pop->status }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($pop->Proxima_Revisao)->format('d/m/Y') }}</td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('pops.edit', $pop->codigo) }}" class="btn btn-warning">Editar</a>
                                
                                {{-- Botão Obsoleto --}}
                                <form action="{{ route('pops.obsolete', $pop->codigo) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Deseja marcar como obsoleto?')">Obsoleto</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Nenhum POP encontrado.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>