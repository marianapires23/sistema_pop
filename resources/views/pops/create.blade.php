<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Integração - NazcaPOPs</title>
    <link rel="icon" type="image/png" href="IMG/letra-n.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="CSS/cadastro_treinamento.css">
    <style>
        /* Pequeno ajuste para a tabela de POPs interna */
        .tabela-pop-container {
            border: 1px solid #ddd;
            border-radius: 8px;
            max-height: 200px;
            overflow-y: auto;
            background: #fff;
        }
        .tabela-pop-container table {
            width: 100%;
            border-collapse: collapse;
        }
        .tabela-pop-container th, .tabela-pop-container td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 0.9rem;
        }
        .tabela-pop-container th { background: #f8f9fa; position: sticky; top: 0; }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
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
                        <i class="fas fa-file-medical" class="active"></i>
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
                    <a href="cadastro_colaboradores.blade.php">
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
                <img src="IMG/nazca-logo-png_seeklogo-97682.png" alt="Logo Nazca" class="logo-img">
                <h1 class="header-title">Gestão de POPs e Treinamentos</h1>
            </div>
        </header>

        <main class="page-content">
            <div class="form-header">
                <h2><i class="fas fa-user-plus"></i> Cadastrar Integração</h2>
                <p>Preencha os dados do colaborador para vincular aos POPs do setor.</p>
            </div>

            {{-- Mensagens de Feedback --}}
            @if(session('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li><i class="fas fa-exclamation-triangle"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('trainings.store') }}" method="POST" class="form-card">
                @csrf

                <div class="form-section">
                    <div class="section-title"><i class="fas fa-id-card"></i> Identificação</div>
                    <div class="form-grid">
                        
                        <div class="form-group col-12">
                            <label for="colaborador">Nome do Colaborador <span class="required">*</span></label>
                            <input type="text" name="colaborador" id="colaborador" value="{{ old('colaborador') }}" required placeholder="Nome completo">
                        </div>

                        <div class="form-group col-6">
                            <label for="cd_setor">Setor <span class="required">*</span></label>
                            <select name="cd_setor" id="cd_setor" required>
                                <option value="" disabled selected>Selecione o setor...</option>
                                @foreach($setores as $setor)
                                    <option value="{{ $setor->cd_setor }}" {{ old('cd_setor') == $setor->cd_setor ? 'selected' : '' }}>
                                        {{ $setor->nome_setor }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-6">
                            <label for="cargo">Cargo <span class="required">*</span></label>
                            <input type="text" name="cargo" id="cargo" value="{{ old('cargo') }}" placeholder="Ex: Operador" required>
                        </div>

                    </div>
                </div>

                <div class="form-section">
                    <div class="section-title"><i class="fas fa-calendar-alt"></i> Prazos e Status</div>
                    <div class="form-grid">
                        
                        <div class="form-group col-4">
                            <label for="data_de_integracao">Data de Integração</label>
                            <input type="date" name="data_de_integracao" id="data_de_integracao" value="{{ old('data_de_integracao', date('Y-m-d')) }}">
                        </div>

                        <div class="form-group col-4">
                            <label for="prazo_de_integracao">Prazo Limite</label>
                            <input type="date" name="prazo_de_integracao" id="prazo_de_integracao" value="{{ old('prazo_de_integracao') }}">
                        </div>

                        <div class="form-group col-4">
                            <label for="status">Status</label>
                            <select name="status" id="status">
                                <option value="Pendente" {{ old('status') == 'Pendente' ? 'selected' : '' }}>Pendente</option>
                                <option value="Em Andamento" {{ old('status') == 'Em Andamento' ? 'selected' : '' }}>Em Andamento</option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="form-section">
                    <div class="section-title"><i class="fas fa-clipboard-list"></i> POPs Vinculados</div>
                    <div class="form-group col-12">
                        <label>Estes POPs serão atribuídos automaticamente ao colaborador:</label>
                        <div class="tabela-pop-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Código do POP</th>
                                        <th>Nome/Descrição</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pops as $pop)
                                        <tr>
                                            <td><strong>{{ $pop->codigo_pop }}</strong></td>
                                            <td>{{ $pop->nome_pop ?? 'Procedimento Padrão' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="form-footer">
                    <button class="btn btn-outline" type="reset">
                        <i class="fas fa-eraser"></i> Limpar
                    </button>
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-save"></i> Finalizar Cadastro
                    </button>
                </div>
            </form>
        </main>
    </div>
</div>

<footer class="footer">
    <div class="footer-bottom">
        <p>© 2026 Nazca Cosméticos | Todos os direitos reservados</p>
    </div>
</footer>

<script src="JS/cadastro_treinamento.js"></script>
</body>
</html>