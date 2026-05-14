<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Integração</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f2f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 30px;
        }

        form {
            background-color: white;
            width: 650px;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
            font-size: 24px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
            color: #444;
            font-weight: bold;
            font-size: 14px;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
            background-color: #fff;
        }

        input:focus,
        select:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background-color: #28a745;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #218838;
        }

        .tabela-pop {
            margin-top: 15px;
            border: 1px solid #dcdcdc;
            border-radius: 10px;
            overflow: hidden;
            background-color: white;
            max-height: 250px;
            overflow-y: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #f8f9fa;
            padding: 10px;
            text-align: left;
            border-bottom: 2px solid #dee2e6;
            font-size: 12px;
            color: #555;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            font-size: 12px;
            color: #666;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        ul {
            list-style: none;
        }

        .row {
            display: flex;
            gap: 15px;
        }

        .row .col {
            flex: 1;
        }
    </style>
</head>

<body>

<form action="{{ route('trainings.store') }}" method="POST">
    @csrf

    <h1>Cadastrar Integração</h1>

    {{-- Mensagem de sucesso --}}
    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Mensagens de erro --}}
    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <label>Nome do Colaborador</label>

    <input
        type="text"
        name="colaborador"
        value="{{ old('colaborador') }}"
        required
    >

    <label>Setor (Selecione pelo Nome)</label>

    <select name="cd_setor" required>
    <option value="">-- Selecione o Setor --</option>

    @foreach($setores as $setor)
        <option
            value="{{ $setor->cd_setor }}"
            {{ old('cd_setor') == $setor->cd_setor ? 'selected' : '' }}
        >
            {{ $setor->nome_setor }}
        </option>
    @endforeach
</select>

    <label>Cargo</label>

<input
    type="text"
    name="cargo"
    value="{{ old('cargo') }}"
    placeholder="Digite o cargo do colaborador"
    required
>

    <div class="row">

        <div class="col">
            <label>Data de Integração</label>

            <input
                type="date"
                name="data_de_integracao"
                value="{{ old('data_de_integracao', date('Y-m-d')) }}"
            >
        </div>

        <div class="col">
            <label>Prazo Limite</label>

            <input
                type="date"
                name="prazo_de_integracao"
                value="{{ old('prazo_de_integracao') }}"
            >
        </div>

    </div>

    <label>Status</label>

    <select name="status">
        <option value="Pendente">Pendente</option>
        <option value="Em Andamento">Em Andamento</option>
    </select>

    <label style="margin-top: 25px;">
        Lista de POPs que serão vinculados:
    </label>

    <div class="tabela-pop">

        <table>

            <thead>
                <tr>
                    <th>Código do POP</th>
                </tr>
            </thead>

            <tbody>

                @foreach($pops as $pop)
                    <tr>

                        <td>
                            <strong>{{ $pop->codigo_pop }}</strong>
                        </td>

                    </tr>
                @endforeach

            </tbody>

        </table>

    </div>

    <button type="submit">
        Finalizar Cadastro
    </button>

</form>

</body>
</html>