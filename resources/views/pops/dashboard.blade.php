<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – Nazca POPs</title>
    <link rel="icon" type="image/png" href="IMG/letra-n.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="CSS/dashboard.css">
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
                    <a href="consultar_colaboradores.blade.phpl">
                        <i class="fas fa-graduation-cap"></i>
                        <span class="link-text">Consultar Colaboradores</span>
                    </a>
                </li>

                <li class="menu-category">Visão Geral</li>
                <li>
                    <a href="dashboard.blade.php" class="active">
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

            <!-- ───────────────────────────────────────
                 CABEÇALHO DA PÁGINA
                 PHP: data atual via <?= date('d/m/Y') ?>
            ─────────────────────────────────────── -->
            <div class="dash-page-header">
                <div>
                    <h2><i class="fas fa-chart-line"></i> Dashboard</h2>
                    <p id="dashDate">Carregando data...</p>
                </div>
                <div class="dash-header-actions">
                    <!-- PHP: botão exporta relatório via /relatorios/exportar.php -->
                    <button class="btn-export" onclick="window.print()">
                        <i class="fas fa-download"></i> Exportar Relatório
                    </button>
                </div>
            </div>

            <!-- ───────────────────────────────────────
                 ALERTAS DE VENCIMENTO
                 PHP: SELECT COUNT(*) FROM pops WHERE data_proxima_revisao <= DATE_ADD(NOW(), INTERVAL 30 DAY)
                 Renderizado via /api/dashboard/alertas.php
            ─────────────────────────────────────── -->
            <div id="alertasContainer">
                <!-- Gerado pelo JS / PHP -->
            </div>

            <!-- ───────────────────────────────────────
                 KPI CARDS
                 PHP: cada valor vem de /api/dashboard/kpis.php
                 Retorna JSON: { total_pops, trein_concluidos, trein_pendentes, colaboradores, conformidade }
            ─────────────────────────────────────── -->
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-icon kpi-icon--vinho">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="kpi-body">
                        <span class="kpi-label">Total de POPs</span>
                        <span class="kpi-value" id="kpi-total-pops">—</span>
                        <span class="kpi-sub" id="kpi-pops-vigentes">— vigentes</span>
                    </div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon kpi-icon--green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="kpi-body">
                        <span class="kpi-label">Treinamentos Concluídos</span>
                        <span class="kpi-value" id="kpi-trein-ok">—</span>
                        <span class="kpi-sub" id="kpi-trein-ok-sub">este mês</span>
                    </div>
                </div>
                <div class="kpi-card kpi-card--alert" id="kpi-card-pendentes">
                    <div class="kpi-icon kpi-icon--red">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="kpi-body">
                        <span class="kpi-label">Treinamentos Pendentes</span>
                        <span class="kpi-value" id="kpi-trein-pend">—</span>
                        <span class="kpi-sub kpi-sub--red" id="kpi-pend-sub">— atrasados</span>
                    </div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon kpi-icon--blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="kpi-body">
                        <span class="kpi-label">Colaboradores</span>
                        <span class="kpi-value" id="kpi-colab">—</span>
                        <span class="kpi-sub" id="kpi-colab-sub">em — setores</span>
                    </div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon kpi-icon--yellow">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="kpi-body">
                        <span class="kpi-label">Índice de Conformidade</span>
                        <span class="kpi-value" id="kpi-conformidade">—</span>
                        <span class="kpi-sub" id="kpi-conf-sub">Meta: 90%</span>
                    </div>
                </div>
            </div>

            <!-- ───────────────────────────────────────
                 LINHA 1: Conformidade por Setor + Status Treinamentos
            ─────────────────────────────────────── -->
            <div class="dash-grid-2">

                <!-- CONFORMIDADE POR SETOR -->
                <div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <i class="fas fa-chart-bar"></i> Conformidade por Setor
                        </div>
                        <!-- PHP: dados de /api/dashboard/conformidade_setor.php -->
                    </div>
                    <div class="dash-card-body">
                        <div class="bar-chart" id="chartSetor">
                            <!-- Gerado pelo JS -->
                        </div>
                    </div>
                </div>

                <!-- STATUS DOS TREINAMENTOS (DONUT SVG) -->
                <div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <i class="fas fa-chart-pie"></i> Status dos Treinamentos
                        </div>
                    </div>
                    <div class="dash-card-body donut-wrap">
                        <!-- PHP: dados de /api/dashboard/status_treinamentos.php -->
                        <svg id="donutSvg" width="130" height="130" viewBox="0 0 130 130">
                            <circle cx="65" cy="65" r="52" fill="none" stroke="#E0E0E0" stroke-width="16"/>
                            <!-- Segmentos gerados pelo JS -->
                        </svg>
                        <div class="donut-center-text">
                            <span id="donutPct">—</span>
                            <small>concluído</small>
                        </div>
                        <div class="donut-legend" id="donutLegend">
                            <!-- Gerado pelo JS -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- ───────────────────────────────────────
                 LINHA 2: POPs por Status (barras) + Evolução Mensal
            ─────────────────────────────────────── -->
            <div class="dash-grid-2">

                <!-- POPs POR STATUS -->
                <div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <i class="fas fa-file-alt"></i> POPs por Status
                        </div>
                    </div>
                    <div class="dash-card-body">
                        <div class="bar-chart" id="chartPopsStatus">
                            <!-- Gerado pelo JS -->
                        </div>
                    </div>
                </div>

                <!-- EVOLUÇÃO MENSAL DE CONFORMIDADE -->
                <div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <i class="fas fa-trending-up"></i> Evolução da Conformidade
                        </div>
                        <span class="dash-card-badge">Últimos 6 meses</span>
                    </div>
                    <div class="dash-card-body">
                        <div class="line-chart-wrap" id="chartEvolucao">
                            <!-- Gerado pelo JS -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- ───────────────────────────────────────
                 LINHA 3: POPs a Vencer + Atividade Recente
            ─────────────────────────────────────── -->
            <div class="dash-grid-2">

                <!-- POPs PRÓXIMOS AO VENCIMENTO -->
                <div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <i class="fas fa-calendar-exclamation"></i> Controle de Vencimentos
                        </div>
                        <a href="consulta_pop.html" class="dash-card-link">Ver todos</a>
                    </div>
                    <div class="dash-card-body" style="padding:0">
                        <table class="mini-table" id="tabelaVencimentos">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>POP</th>
                                    <th>Setor</th>
                                    <th>Vencimento</th>
                                    <th>Situação</th>
                                </tr>
                            </thead>
                            <tbody id="vencimentosBody">
                                <!-- Gerado pelo JS -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ATIVIDADE RECENTE -->
                <div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <i class="fas fa-history"></i> Atividade Recente
                        </div>
                    </div>
                    <div class="dash-card-body" style="padding:0">
                        <ul class="activity-list" id="activityList">
                            <!-- Gerado pelo JS -->
                        </ul>
                    </div>
                </div>
            </div>

            <!-- ───────────────────────────────────────
                 LINHA 4: Ranking de Colaboradores com Pendências
            ─────────────────────────────────────── -->
            <div class="dash-card dash-card--full">
                <div class="dash-card-header">
                    <div class="dash-card-title">
                        <i class="fas fa-user-clock"></i> Colaboradores com Treinamentos Pendentes
                    </div>
                    <a href="consultar_colaboradores.html" class="dash-card-link">Ver todos</a>
                </div>
                <div class="dash-card-body" style="padding:0">
                    <table class="mini-table" id="tabelaPendentes">
                        <thead>
                            <tr>
                                <th>Colaborador</th>
                                <th>Cargo</th>
                                <th>Setor</th>
                                <th>POPs Pendentes</th>
                                <th>Conformidade</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="pendentesBody">
                            <!-- Gerado pelo JS -->
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

<footer class="footer">
    <div class="footer-bottom">
        <p>© 2026 Nazca Cosméticos | Todos os direitos reservados</p>
    </div>
</footer>

<script src="JS/dashboard.js"></script>
</body>
</html>
