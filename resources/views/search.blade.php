<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Treinamentos - Consulta</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body{
            background-color: #f2f5f9;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Estilo do Formulário */
        .container-busca {
            background-color: white;
            width: 100%;
            max-width: 500px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
            font-size: 22px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 20px;
            outline: none;
        }

        input:focus {
            border-color: #007bff;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background-color: #007bff;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        /* Estilo da Tabela */
        .tabela-container {
            width: 100%;
            max-width: 1100px; /* Aumentado para caber a nova coluna */
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #007bff;
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            color: #444;
        }

        tr:hover {
            background-color: #f1f7ff;
        }

        /* Badge de Status */
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background-color: #eee;
        }

        .vazio {
            text-align: center;
            margin-top: 20px;
            color: #777;
            font-size: 18px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <div class="container-busca">
        <h1>Consultar Treinamentos</h1>
        <form action="{{ route('trainings.result') }}" method="POST">
            @csrf
            <label>Nome do colaborador</label>
            <input 
                type="text" 
                name="colaborador" 
                placeholder="Ex: João Silva"
                value="{{ old('colaborador', request('colaborador')) }}"
                required
            >
            <button type="submit">Pesquisar</button>
        </form>
    </div>

    @if(isset($trainings))
        @if($trainings->count() > 0)
            <div class="tabela-container">
                <table>
                    <thead>
                        <tr>
                            <th>Colaborador</th>
                            <th>Setor</th>
                            <th>Código POP</th>
                            <th>Cargo</th>
                            <th>Data Integração</th>
                            <th>Prazo</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trainings as $training)
                            <tr>
                                <td><strong>{{ $training->colaborador }}</strong></td>
                                {{-- Exibe o nome do setor vindo do relacionamento --}}
                                <td>{{ $training->sector->nome_setor}}</td>
                                <td>{{ $training->codigo_pop }}</td>
                                <td>{{ $training->cargo }}</td>
                                <td>{{ date('d/m/Y', strtotime($training->data_de_integracao)) }}</td>
                                <td>{{ date('d/m/Y', strtotime($training->prazo_de_integracao)) }}</td>
                                <td>
                                    <span class="status-badge">{{ $training->status }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="vazio">
                🔍 Nenhum treinamento encontrado para este colaborador.
            </div>
        @endif
    @endif

</body>
</html>