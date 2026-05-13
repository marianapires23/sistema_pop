<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Novo POP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h3 class="mb-0">Cadastrar Novo POP</h3>
        </div>
        
        <div class="card-body">
            <form action="{{ route('pops.store') }}" method="POST">
                @csrf <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label">Nome do POP</label>
                        <input type="text" name="Nome_POP" class="form-control" required placeholder="Ex: Higienização de Mãos">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Setor</label>
                        <select name="cd_setor" class="form-select" required>
                            <option value="">Selecione o Setor</option>
                            @foreach($setores as $setor)
                                <option value="{{ $setor->cd_setor }}">{{ $setor->nome_setor }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Controle de Documento</label>
                        <input type="text" name="controle_doc" class="form-control" placeholder="Ex: DOC-001">
                    </div>

                    <div class="col-md-4 mb-3">
    <label class="form-label">Código do POP</label>
    <input type="text" name="codigo" class="form-control" required>
</div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Revisão Nº</label>
                        <input type="number" name="Revisao" class="form-control" value="1">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="Ativo">Ativo</option>
                            <option value="Em Revisão">Em Revisão</option>
                            <option value="Obsoleto">Obsoleto</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Data da Última Revisão</label>
                        <input type="date" name="Ultima_Revisao" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Data da Próxima Revisão</label>
                        <input type="date" name="Proxima_Revisao" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Treinamentos Necessários</label>
                    <textarea name="treinamentos" class="form-control" rows="3" placeholder="Descreva os treinamentos associados..."></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Observações</label>
                    <textarea name="observacoes" class="form-control" rows="4" placeholder="Observações técnicas gerais..."></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('pops.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-success">Salvar POP</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>