<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar POPs - Nazca</title>
    <link rel="icon" type="image/png" href="{{ asset('IMG/letra-n.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/CSS/consulta_pop.css') }}">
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
                        <i class="fas fa-file-alt" class="active"></i>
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
            <button class="toggle-btn"><i class="fas fa-bars"></i></button>
            <div class="header-center-content">
                <img src="{{ asset('IMG/nazca-logo-png_seeklogo-97682.png') }}" alt="Logo Nazca" class="logo-img">
                <h1 class="header-title">Consulta de Procedimentos</h1>
            </div>
        </header>

        <main class="page-content">
            <div class="page-header">
                <div class="page-header-left">
                    <h2><i class="fas fa-search"></i> Lista de POPs</h2>
                </div>
                <div class="total-badge">{{ $pops->count() }} Registros</div>
            </div>

            <section class="filter-card">
                <form action="{{ route('pops.index') }}" method="GET">
                    <div class="filter-grid">
                        <div class="filter-group">
                            <label>Código</label>
                            <input type="text" name="codigo" value="{{ request('codigo') }}" placeholder="Ex: AL 001">
                        </div>
                        <div class="filter-group">
                            <label>Setor</label>
                            <select name="cd_setor">
                                <option value="">Todos os Setores</option>
                                @foreach($setores as $setor)
                                    <option value="{{ $setor->cd_setor }}" {{ request('cd_setor') == $setor->cd_setor ? 'selected' : '' }}>
                                        {{ $setor->nome_setor }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>Status</label>
                            <select name="status">
                                <option value="">Todos</option>
                                <option value="Aprovado">Aprovado</option>
                                <option value="Elaborar">Elaborar</option>
                                <option value="Obsoleto">Obsoleto</option>
                            </select>
                        </div>
                    </div>
                    <div class="filter-actions">
                        <a href="{{ route('pops.index') }}" class="btn-filter-clear">Limpar</a>
                        <button type="submit" class="btn-filter-search">Filtrar</button>
                    </div>
                </form>
            </section>

            <section class="table-card">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Descrição</th>
                                <th>Setor</th>
                                <th>Status</th>
                                <th>Revisão</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pops as $pop)
                                <tr>
                                    <td><strong>{{ $pop->codigo }}</strong></td>
                                    <td>{{ $pop->descricao }}</td>
                                    <td>{{ $pop->sector->nome_setor ?? 'Setor '.$pop->cd_setor }}</td>
                                    <td><span class="badge badge-{{ strtolower($pop->status) }}">{{ $pop->status }}</span></td>
                                    <td>{{ $pop->Proxima_Revisao ? date('d/m/Y', strtotime($pop->Proxima_Revisao)) : '-' }}</td>
                                    <td>
                                        <a href="{{ route('pops.edit', $pop->getKey()) }}" class="btn-action">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="state-empty">Nenhum registro encontrado.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</div>
<script src="{{ asset('js/JS/consulta_pop.js') }}"></script>

</body>
</html>