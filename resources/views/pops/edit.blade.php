<form action="{{ route('pops.update', $pop->cd_pop) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nome do POP</label>
        <input type="text" name="Nome_POP" class="form-control" value="{{ $pop->Nome_POP }}">
    </div>

    <div class="mb-3">
        <label>Setor</label>
        <select name="cd_setor" class="form-control">
            @foreach($setores as $setor)
                <option value="{{ $setor->cd_setor }}" {{ $pop->cd_setor == $setor->cd_setor ? 'selected' : '' }}>
                    {{ $setor->nome_setor }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
</form>