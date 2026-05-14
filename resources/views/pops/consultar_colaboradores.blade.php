<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Colaboradores - NazcaPOPs</title>
    <link class="icon" type="image/png" href="{{ asset('IMG/letra-n.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/CSS/consulta_treinamento.css') }}">
    
    <style>
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-pendente { background: #fff3cd; color: #856404; }
        .status-concluido { background: #d4edda; color: #155724; }
        
        /* Ajuste fino para os novos campos de filtro */
        .filter-grid-custom {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
            width: 100%;
        }
        .filter-group-custom {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .filter-group-custom select, .filter-group-custom input {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            background-color: #fff;
            height: 42px;
            font-size: 14px;
        }

        /* --- ESTILOS DO MODAL DE POPS --- */
        .btn-ver-pops {
            background-color: #0056b3;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: background 0.2s;
        }
        .btn-ver-pops:hover {
            background-color: #004085;
        }

        .custom-modal-backdrop {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            align-items: center;
            justify-content: center;
        }

        .custom-modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            animation: fadeInModal 0.3s ease-out;
        }

        @keyframes fadeInModal {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .custom-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .custom-modal-header h3 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }
        .custom-modal-close {
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            color: #aaa;
        }
        .custom-modal-close:hover {
            color: #000;
        }

        .pop-tags-container {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 15px;
            max-height: 250px;
            overflow-y: auto;
            padding-right: 5px;
        }
        .pop-code-badge {
            background-color: #e9ecef;
            color: #495057;
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 13px;
            border: 1px solid #ced4da;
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
                    <a href="cadastro_colaboradores.blade.php">
                        <i class="fas fa-users-cog"></i>
                        <span class="link-text">Cadastrar Colaboradores</span>
                    </a>
                </li>
                <li>
                    <a href="consultar_colaboradores.blade.phpl" class="active">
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
            <div class="page-header">
                <div class="page-header-left">
                    <h2><i class="fas fa-search"></i> Consultar Treinamentos</h2>
                    <p>Pesquise e acompanhe os treinamentos e prazos de integração.</p>
                </div>
                <div class="page-header-right">
                    @if(isset($trainingsGrouped))
                        <span class="total-badge">{{ $trainingsGrouped->count() }} Colaboradores Encontrados</span>
                    @endif
                </div>
            </div>

            <!-- Filtros -->
            <div class="filter-card">
                <form action="{{ route('trainings.result') }}" method="POST">
                    @csrf
                    <div class="filter-grid-custom">
                        <div class="filter-group-custom">
                            <label for="colaborador"><i class="fas fa-user"></i> Nome do Colaborador</label>
                            <input type="text" name="colaborador" id="colaborador" placeholder="Filtrar por nome..." value="{{ old('colaborador', request('colaborador')) }}">
                        </div>

                        <div class="filter-group-custom">
                            <label for="cargo"><i class="fas fa-briefcase"></i> Cargo</label>
                            <input type="text" name="cargo" id="cargo" placeholder="Filtrar por cargo..." value="{{ old('cargo', request('cargo')) }}">
                        </div>

                        <div class="filter-group-custom">
                            <label for="status"><i class="fas fa-info-circle"></i> Status</label>
                            <select name="status" id="status">
                                <option value="">Todos os Status</option>
                                @if(isset($statuses))
                                    @foreach($statuses as $item)
                                        <option value="{{ $item->status }}" {{ old('status', request('status')) == $item->status ? 'selected' : '' }}>
                                            {{ $item->status }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    
                    <div class="filter-actions" style="margin-top: 15px; display: flex; justify-content: flex-end;">
                        <button type="submit" class="btn-filter-search">
                            <i class="fas fa-search"></i> Pesquisar com Filtros
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabela de Resultados -->
            @if(isset($trainingsGrouped))
                @if($trainingsGrouped->count() > 0)
                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Colaborador</th>
                                        <th>Setor</th>
                                        <th>Cargo</th>
                                        <th>Data Integração</th>
                                        <th>Prazo Limite</th>
                                        <th>Status</th>
                                        <th>Procedimentos</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($trainingsGrouped as $colaborador => $records)
                                        @php
                                            $infoGeral = $records->first();
                                            $modalId = 'modal_' . Str::slug($colaborador, '_');
                                        @endphp
                                        <tr>
                                            <td><strong>{{ $colaborador }}</strong></td>
                                            <td>{{ $infoGeral->sector->nome_setor ?? $infoGeral->nome_setor }}</td>
                                            <td>{{ $infoGeral->cargo }}</td>
                                            <td>{{ $infoGeral->data_de_integracao ? date('d/m/Y', strtotime($infoGeral->data_de_integracao)) : '-' }}</td>
                                            <td>{{ $infoGeral->prazo_de_integracao ? date('d/m/Y', strtotime($infoGeral->prazo_de_integracao)) : '-' }}</td>
                                            <td>
                                                <span class="status-badge {{ $infoGeral->status == 'Concluído' ? 'status-concluido' : 'status-pendente' }}">
                                                    {{ $infoGeral->status }}
                                                </span>
                                            </td>
                                            <td>
                                                <button type="button" class="btn-ver-pops" onclick="abrirModal('{{ $modalId }}')">
                                                    <i class="fas fa-eye"></i> Ver POPs ({{ $records->count() }})
                                                </button>

                                                <!-- Modal Dinâmico -->
                                                <div id="{{ $modalId }}" class="custom-modal-backdrop" onclick="fecharModalFora(event, '{{ $modalId }}')">
                                                    <div class="custom-modal-content" onclick="event.stopPropagation()">
                                                        <div class="custom-modal-header">
                                                            <h3>POPs - {{ $colaborador }}</h3>
                                                            <span class="custom-modal-close" onclick="fecharModal('{{ $modalId }}')">&times;</span>
                                                        </div>
                                                        <div class="custom-modal-body">
                                                            <p style="font-size: 14px; color: #666; margin-bottom: 10px;">Códigos vinculados:</p>
                                                            <div class="pop-tags-container">
                                                                @foreach($records as $row)
                                                                    <span class="pop-code-badge">{{ $row->codigo_pop }}</span>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="state-empty">
                        <i class="fas fa-search-minus"></i>
                        <p>Nenhum treinamento encontrado.</p>
                    </div>
                @endif
            @endif
        </main>
    </div>
</div>

<footer class="footer">
    <div class="footer-bottom">
        <p>© 2026 Nazca Cosméticos | Todos os direitos reservados</p>
    </div>
</footer>

<!-- Scripts -->
<script src="{{ asset('JS/cadastro_treinamento.js') }}"></script>

<script>
    /**
     * Abre o modal específico pelo ID
     */
    function abrirModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden'; // Previne scroll ao fundo
        }
    }

    /**
     * Fecha o modal específico pelo ID
     */
    function fecharModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto'; // Restaura scroll
        }
    }

    /**
     * Fecha o modal ao clicar fora da área de conteúdo (no backdrop)
     */
    function fecharModalFora(event, id) {
        if (event.target.id === id) {
            fecharModal(id);
        }
    }

    // Atalho para fechar modais com a tecla ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape") {
            const modals = document.querySelectorAll('.custom-modal-backdrop');
            modals.forEach(modal => {
                if (modal.style.display === 'flex') {
                    fecharModal(modal.id);
                }
            });
        }
    });
</script>

</body>
</html>





<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Colaboradores</title>
    <link rel="icon" type="image/png" href="IMG/letra-n.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="CSS/consulta_treinamento.css">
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
                    <a href="cadastro_pop.html">
                        <i class="fas fa-file-medical"></i>
                        <span class="link-text">Cadastrar POPs</span>
                    </a>
                </li>
                <li>
                    <a href="consulta_pop.html">
                        <i class="fas fa-file-alt"></i>
                        <span class="link-text">Consultar POPs</span>
                    </a>
                </li>

                <li class="menu-category">Colaboradores</li>
                <li>
                    <a href="cadastro_colaboradores.html">
                        <i class="fas fa-users-cog"></i>
                        <span class="link-text">Cadastrar Colaboradores</span>
                    </a>
                </li>
                <li>
                    <a href="consultar_colaboradores.html" class="active">
                        <i class="fas fa-graduation-cap"></i>
                        <span class="link-text">Consultar Colaboradores</span>
                    </a>
                </li>

                <li class="menu-category">Visão Geral</li>
                <li>
                    <a href="dashboard.html">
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

            <!-- CABEÇALHO DA PÁGINA -->
            <div class="page-header">
                <div class="page-header-left">
                    <h2><i class="fas fa-graduation-cap"></i> Consultar Colaboradores</h2>
                    <p>Pesquise e acompanhe os treinamentos realizados e pendentes dos colaboradores.</p>
                </div>
                <div class="page-header-right">
                    <span class="total-badge" id="totalBadge">Carregando...</span>
                </div>
            </div>

            <!-- FILTROS DE PESQUISA -->
            <div class="filter-card">
                <div class="filter-card-title">
                    <i class="fas fa-search"></i> Filtros de Pesquisa
                </div>
                <div class="filter-grid">

                    <div class="filter-group filter-group--wide">
                        <label for="filtroColaborador">
                            <i class="fas fa-user"></i> Nome do Colaborador
                        </label>
                        <input type="text" id="filtroColaborador" placeholder="Digite o nome do colaborador..." autocomplete="off">
                    </div>

                    <div class="filter-group">
                        <label for="filtroStatus">
                            <i class="fas fa-tag"></i> Status do Treinamento
                        </label>
                        <select id="filtroStatus">
                            <option value="">Todos</option>
                            <option value="Concluído">Concluído</option>
                            <option value="Pendente">Pendente</option>
                            <option value="Solicitado">Solicitado</option>
                            <option value="N.A">N.A</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="filtroPOP">
                            <i class="fas fa-file-alt"></i> POP Relacionado
                        </label>
                        <input type="text" id="filtroPOP" placeholder="Código ou nome do POP..." autocomplete="off">
                    </div>

                    <div class="filter-group">
                        <label for="filtroCargo">
                            <i class="fas fa-briefcase"></i> Cargo
                        </label>
                        <input type="text" id="filtroCargo" placeholder="Ex: Operador, Analista..." autocomplete="off">
                    </div>

                </div>
                <div class="filter-actions">
                    <button class="btn-filter-clear" id="btnLimpar">
                        <i class="fas fa-times"></i> Limpar Filtros
                    </button>
                    <button class="btn-filter-search" id="btnBuscar">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                </div>
            </div>

            <!-- CARDS DE RESUMO -->
            <div class="summary-cards" id="summaryCards" style="display:none;">
                <div class="summary-card summary-card--green">
                    <div class="summary-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="summary-info">
                        <span class="summary-number" id="countConcluido">0</span>
                        <span class="summary-label">Concluídos</span>
                    </div>
                </div>
                <div class="summary-card summary-card--red">
                    <div class="summary-icon"><i class="fas fa-clock"></i></div>
                    <div class="summary-info">
                        <span class="summary-number" id="countPendente">0</span>
                        <span class="summary-label">Pendentes</span>
                    </div>
                </div>
                <div class="summary-card summary-card--yellow">
                    <div class="summary-icon"><i class="fas fa-hourglass-half"></i></div>
                    <div class="summary-info">
                        <span class="summary-number" id="countSolicitado">0</span>
                        <span class="summary-label">Solicitados</span>
                    </div>
                </div>
                <div class="summary-card summary-card--gray">
                    <div class="summary-icon"><i class="fas fa-minus-circle"></i></div>
                    <div class="summary-info">
                        <span class="summary-number" id="countNA">0</span>
                        <span class="summary-label">N.A</span>
                    </div>
                </div>
            </div>

            <!-- ESTADO DE CARREGAMENTO -->
            <div class="state-loading" id="stateLoading">
                <div class="spinner"></div>
                <p>Buscando treinamentos...</p>
            </div>

            <!-- ESTADO VAZIO -->
            <div class="state-empty" id="stateEmpty" style="display:none;">
                <i class="fas fa-user-graduate"></i>
                <p>Nenhum treinamento encontrado para os filtros informados.</p>
                <span>Tente ajustar os critérios de pesquisa.</span>
            </div>

            <!-- TABELA DE RESULTADOS -->
            <div class="table-card" id="tableCard" style="display:none;">
                <div class="table-responsive">
                    <table class="data-table" id="tabelaTreinamentos">
                        <thead>
                            <tr>
                                <th>Colaborador</th>
                                <th>Cargo</th>
                                <th>POP Relacionado</th>
                                <th>Status</th>
                                <th>Data Realização</th>
                                <th>Evidência</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody id="tabelaBody">
                            <!-- Linhas geradas via JS/PHP -->
                        </tbody>
                    </table>
                </div>
                <div class="table-footer">
                    <span id="registrosInfo"></span>
                    <div class="pagination" id="paginacao"></div>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- MODAL DE DETALHES DO TREINAMENTO -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3 id="modalTitulo"><i class="fas fa-graduation-cap"></i> Detalhes do Treinamento</h3>
            <button class="modal-close" id="modalClose"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body" id="modalBody">
            <!-- Preenchido via JS -->
        </div>
        <div class="modal-footer">
            <button class="btn-modal-secondary" id="modalCloseBtn">Fechar</button>
        </div>
    </div>
</div>

<footer class="footer">
    <div class="footer-bottom">
        <p>© 2026 Nazca Cosméticos | Todos os direitos reservados</p>
    </div>
</footer>

<script src="JS/consulta_treinamentos.js"></script>

</body>
</html>