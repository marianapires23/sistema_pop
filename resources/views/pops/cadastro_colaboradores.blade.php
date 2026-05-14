<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Colaboradores | Nazca</title>
    <link rel="icon" type="image/png" href="{{ asset('IMG/letra-n.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/CSS/cadastro_treinamento.css') }}">
    
    <style>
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

        .input-hint {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 5px;
            color: #0056b3;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .required {
            color: #e74c3c;
        }
    </style>
</head>
<body>

<div class="app-container">
  
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo-icon">N</div>
            <span class="logo-text">Nazca<strong>POPs</strong></span>
        </div>
        <nav class="sidebar-nav">
            <ul class="nav-links">
                <li class="menu-category">Gestão de POPs</li>
                <li>
                    <a href="create.blade.php">
                        <i class="fas fa-file-medical"></i>
                        <span class="link-text">Cadastrar POPs</span>
                    </a>
                </li>
                <li>
                    <a href="edit.blade.php">
                        <i class="fas fa-file-alt"></i>
                        <span class="link-text">Consultar POPs</span>
                    </a>
                </li>

                <li class="menu-category">Colaboradores</li>
                <li>
                    <a href="cadastro_colaboradores.blade.php" class="active">
                        <i class="fas fa-users-cog"></i>
                        <span class="link-text">Cadastrar Colaboradores</span>
                    </a>
                </li>
                <li>
                    <a href="consultar_colaboradores.blade.phpl">
                        <i class="fas fa-graduation-cap"></i>
                        <span class="link-text">Consultar Colaboradores</span>
                    </a>
                </li>

                <li class="menu-category">Visão Geral</li>
                <li>
                    <a href="dashboard.blade.php">
                        <i class="fas fa-chart-line"></i>
                        <span class="link-text">Dashboard</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <div class="main-wrapper">
       
        <header class="top-header">
            <button class="toggle-btn" id="toggleSidebarBtn">
                <i class="fas fa-chevron-left" id="sidebarArrow"></i>
            </button>
            <div class="header-center-content">
                <img src="{{ asset('IMG/nazca-logo-png_seeklogo-97682.png') }}" alt="Logo Nazca" class="logo-img">
                <h1 class="header-title">Gestão de POPs e Treinamentos</h1>
            </div>
        </header>

        <main class="page-content">
            <div class="form-header">
                <h2><i class="fas fa-user-plus"></i> Cadastrar Colaboradores</h2>
                <p>Preencha os campos abaixo para registrar um novo colaborador e vincular os treinamentos automaticamente.</p>
            </div>

            @if(session('success'))
                <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('trainings.store') }}" method="POST">
                @csrf
                <div class="form-card">
                    
                    <div class="form-section">
                        <div class="section-title"><i class="fas fa-id-card"></i> Informações do Colaborador</div>
                        <div class="form-grid">
                            <div class="form-group col-12">
                                <label for="colaborador">Nome Completo <span class="required">*</span></label>
                                <input type="text" name="colaborador" id="colaborador" placeholder="Digite o nome do colaborador" required class="form-control">
                            </div>

                            <div class="form-group col-12">
                                <label for="cargo">Cargo / Função <span class="required">*</span></label>
                                <div class="input-with-icon">
                                    <input type="text" name="cargo" id="cargo" placeholder="Ex: Operador de Máquina, Analista de Qualidade..." required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-title"><i class="fas fa-graduation-cap"></i> Detalhes do Treinamento</div>
                        <div class="form-grid">

                            <div class="form-group col-3">
                                <label for="data_de_integracao">Data de Realização <span class="required">*</span></label>
                                <input type="date" name="data_de_integracao" id="data_de_integracao" required>
                            </div>

                            <div class="form-group col-3">
                                <label for="prazo_de_integracao">Prazo de Entrega <span class="required">*</span></label>
                                <input type="date" name="prazo_de_integracao" id="prazo_de_integracao" required>
                                <small class="input-hint"><i class="fas fa-magic"></i> Sugestão: +3 meses</small>
                            </div>

                            <div class="form-group col-3">
                                <label for="status">Status Atual <span class="required">*</span></label>
                                <select name="status" id="status" required>
                                    <option value="" disabled selected>Selecione...</option>
                                    <option value="Solicitado">Solicitado</option>
                                    <option value="Em Andamento">Em Andamento</option>
                                    <option value="Concluído">Concluído</option>
                                    <option value="Cancelado">Cancelado</option>
                                </select>
                            </div>

                            <div class="form-group col-3">
                                <label for="cd_setor">Setor Destino <span class="required">*</span></label>
                                <select name="cd_setor" id="cd_setor" required>
                                    <option value="" disabled selected>Selecione o Setor...</option>
                                    @foreach($setores as $setor)
                                        <option value="{{ $setor->cd_setor }}">{{ $setor->nome_setor }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-12">
                                <label style="font-weight: bold; color: #2c3e50; margin-bottom: 10px; display: block;">
                                    <i class="fas fa-link"></i> POPs que serão vinculados (Obrigatórios)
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
                            </div>

                            <div class="form-actions col-12" style="margin-top: 20px; display: flex; gap: 10px;">
                                <button class="btn btn-outline" type="reset" style="padding: 10px 20px; cursor: pointer;">
                                    <i class="fas fa-eraser"></i> Limpar Campos
                                </button>
                                <button class="btn btn-primary" type="submit" style="padding: 10px 20px; cursor: pointer; background-color: #0056b3; color: white; border: none; border-radius: 5px;">
                                    <i class="fas fa-check-circle"></i> Finalizar Cadastro
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </main>
    </div>
</div>

<footer class="footer">
    <div class="footer-bottom" style="text-align: center; padding: 20px; color: #666;">
        <p>© 2026 Nazca Cosméticos | Departamento de Qualidade e Segurança</p>
    </div>
</footer>

<script>
    // Controle da Sidebar
    const btn = document.getElementById('toggleSidebarBtn');
    const sidebar = document.getElementById('sidebar');
    const arrow = document.getElementById('sidebarArrow');

    btn.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        arrow.classList.toggle('fa-chevron-right');
        arrow.classList.toggle('fa-chevron-left');
    });

    // Cálculo Automático de 3 Meses
    document.addEventListener('DOMContentLoaded', function() {
        const inputIntegracao = document.getElementById('data_de_integracao');
        const inputPrazo = document.getElementById('prazo_de_integracao');

        inputIntegracao.addEventListener('change', function() {
            if (this.value) {
                let data = new Date(this.value);
                
                // Adiciona 3 meses (o JS cuida da virada de ano sozinho)
                data.setMonth(data.getMonth() + 3);

                let ano = data.getFullYear();
                let mes = String(data.getMonth() + 1).padStart(2, '0');
                let dia = String(data.getDate()).padStart(2, '0');

                inputPrazo.value = `${ano}-${mes}-${dia}`;
            }
        });
    });
</script>

</body>
</html>