<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore ERP — Painel Executivo</title>
    <style>
        :root {
            --bg-body: #090d16;
            --bg-sidebar: #0f1624;
            --bg-card: #131c2e;
            --bg-hover: #1b263b;
            --border: #26334d;
            --primary: #3b82f6;
            --primary-soft: rgba(59, 130, 246, 0.15);
            --accent: #06b6d4;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --purple: #a855f7;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }

        body {
            background: var(--bg-body);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px 16px;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 24px 8px;
            border-bottom: 1px solid var(--border);
        }

        .brand-logo {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
            color: #fff;
        }

        .brand-text h2 { font-size: 17px; font-weight: 700; }
        .brand-text span { font-size: 11px; color: var(--accent); text-transform: uppercase; letter-spacing: 1px; }

        .nav-menu {
            margin-top: 24px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-item {
            background: transparent;
            border: none;
            color: var(--text-muted);
            padding: 12px 14px;
            border-radius: 8px;
            text-align: left;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s;
        }

        .nav-item:hover { background: var(--bg-hover); color: var(--text-main); }
        .nav-item.active {
            background: var(--primary-soft);
            color: #60a5fa;
            font-weight: 600;
            border-left: 3px solid var(--primary);
        }

        .badge-pill {
            background: var(--primary);
            color: #fff;
            font-size: 11px;
            padding: 2px 7px;
            border-radius: 99px;
        }

        .user-box {
            border-top: 1px solid var(--border);
            padding-top: 16px;
        }

        .user-info {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 10px;
        }

        .user-info strong { display: block; font-size: 14px; color: var(--text-main); }
        .user-role {
            display: inline-block;
            margin-top: 4px;
            font-size: 11px;
            text-transform: uppercase;
            padding: 2px 8px;
            border-radius: 4px;
            background: rgba(16, 185, 129, 0.15);
            color: var(--success);
            font-weight: 700;
        }

        .btn-logout {
            width: 100%;
            padding: 10px;
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #fca5a5;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-logout:hover { background: var(--danger); color: #fff; }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 32px;
            max-width: calc(100% - 260px);
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .topbar h1 { font-size: 24px; font-weight: 700; }
        .topbar p { font-size: 13px; color: var(--text-muted); margin-top: 2px; }

        /* ALERTA INTELIGENTE DE ESTOQUE */
        .stock-banner {
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid var(--warning);
            color: #fcd34d;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 24px;
            display: none;
            align-items: center;
            justify-content: space-between;
            font-size: 14px;
        }

        /* KPIS */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .kpi-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
        }

        .kpi-card span { font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
        .kpi-card h3 { font-size: 26px; margin-top: 8px; font-weight: 700; }
        .kpi-sub { font-size: 12px; margin-top: 6px; color: var(--success); }
        .kpi-sub.warn { color: var(--warning); }

        /* ESTEIRA DE STATUS SUMMARY */
        .pipeline-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 22px;
        }

        .pipe-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 16px;
            border-top: 3px solid var(--border);
        }
        .pipe-card.p-feito { border-top-color: #60a5fa; }
        .pipe-card.p-andamento { border-top-color: var(--warning); }
        .pipe-card.p-preparando { border-top-color: var(--purple); }
        .pipe-card.p-pronto { border-top-color: var(--success); }

        .pipe-card span { font-size: 12px; color: var(--text-muted); display: block; }
        .pipe-card strong { font-size: 22px; margin-top: 4px; display: block; }

        /* CARDS & TABLES */
        .panel-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 20px;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .card-header h3 { font-size: 16px; font-weight: 600; }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; color: var(--text-muted); font-weight: 600; font-size: 12px; text-transform: uppercase; padding: 10px 12px; border-bottom: 1px solid var(--border); }
        td { padding: 12px; border-bottom: 1px solid rgba(38, 51, 77, 0.5); vertical-align: middle; }
        tr:hover td { background: rgba(255,255,255,0.02); }

        /* BADGES DE STATUS */
        .tag {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .tag-ok, .st-pronto { background: rgba(16, 185, 129, 0.15); color: var(--success); }
        .tag-low { background: rgba(239, 68, 68, 0.15); color: #fca5a5; }
        .st-feito { background: rgba(59, 130, 246, 0.15); color: #60a5fa; }
        .st-andamento { background: rgba(245, 158, 11, 0.15); color: #fbbf24; }
        .st-preparando { background: rgba(168, 85, 247, 0.15); color: #d8b4fe; }

        /* CHART BAR */
        .bar-row { margin-bottom: 14px; }
        .bar-label { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 5px; }
        .bar-track { background: var(--bg-body); height: 10px; border-radius: 99px; overflow: hidden; }
        .bar-fill { height: 100%; background: linear-gradient(90deg, var(--primary), var(--accent)); border-radius: 99px; transition: width 0.5s ease; }

        /* FORMS */
        .inline-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }

        input, select {
            background: var(--bg-body);
            border: 1px solid var(--border);
            color: var(--text-main);
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 14px;
        }

        .status-select {
            padding: 5px 8px;
            font-size: 12px;
            border-radius: 6px;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary:hover { background: #2563eb; }

        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: var(--bg-hover);
            color: var(--text-main);
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-sm:hover { border-color: var(--primary); color: #93c5fd; }
        .btn-sm.advance { background: rgba(59, 130, 246, 0.15); border-color: rgba(59, 130, 246, 0.4); color: #93c5fd; }
        .btn-sm.danger { border-color: rgba(239,68,68,0.4); color: #fca5a5; }

        .alert-msg {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
            display: none;
        }
        .alert-msg.error { display: block; background: rgba(239,68,68,0.15); border: 1px solid var(--danger); color: #fca5a5; }
        .alert-msg.success { display: block; background: rgba(16,185,129,0.15); border: 1px solid var(--success); color: #6ee7b7; }

        .tab-section { display: none; }
        .tab-section.active { display: block; }

        @media (max-width: 900px) {
            .sidebar { width: 100%; position: relative; height: auto; }
            .main-content { margin-left: 0; max-width: 100%; }
            .panel-grid, .pipeline-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- BARRA LATERAL FIXA -->
<aside class="sidebar">
    <div>
        <div class="brand">
            <div class="brand-logo">TS</div>
            <div class="brand-text">
                <h2>TechStore</h2>
                <span>Mini-ERP v3.0</span>
            </div>
        </div>

        <nav class="nav-menu">
            <button class="nav-item active" onclick="openTab('visao-geral', this)">
                📊 Visão Geral
            </button>
            <button class="nav-item" onclick="openTab('pedidos', this)">
                📦 Pedidos <span class="badge-pill" id="nav-badge-pedidos">0</span>
            </button>
            <button class="nav-item" onclick="openTab('produtos', this)">
                🏷️ Produtos &amp; Estoque
            </button>
            <button class="nav-item" onclick="openTab('clientes', this)">
                👥 Clientes
            </button>
        </nav>
    </div>

    <div class="user-box">
        <div class="user-info">
            <strong id="sidebar-user-name">Carregando...</strong>
            <span style="font-size: 12px; color: var(--text-muted);" id="sidebar-user-email"></span><br>
            <span class="user-role" id="sidebar-user-role">OPERADOR</span>
        </div>
        <button class="btn-logout" onclick="logout()">Encerrar Sessão</button>
    </div>
</aside>

<!-- CONTEÚDO PRINCIPAL -->
<main class="main-content">
    <div class="topbar">
        <div>
            <h1 id="page-title">Visão Geral Executiva</h1>
            <p>Monitoramento financeiro, controle de estoque e esteira operacional da TechStore</p>
        </div>
        <button class="btn-primary" onclick="carregarDadosERP()">↻ Atualizar Dados</button>
    </div>

    <!-- ALERTA INTELIGENTE DE REPOSIÇÃO -->
    <div class="stock-banner" id="stock-alert-banner">
        <span id="stock-alert-text">⚠️ Atenção: Existem itens com estoque crítico abaixo de 5 unidades.</span>
        <button class="btn-sm" onclick="openTab('produtos', document.querySelectorAll('.nav-item')[2])">Ver Estoque</button>
    </div>

    <!-- ABA 1: VISÃO GERAL -->
    <section id="tab-visao-geral" class="tab-section active">
        <div class="kpi-grid">
            <div class="kpi-card">
                <span>Faturamento Total</span>
                <h3 id="kpi-faturamento">R$ 0,00</h3>
                <div class="kpi-sub">Receita acumulada de vendas</div>
            </div>
            <div class="kpi-card">
                <span>Ticket Médio</span>
                <h3 id="kpi-ticket">R$ 0,00</h3>
                <div class="kpi-sub">Valor médio por pedido</div>
            </div>
            <div class="kpi-card">
                <span>Pedidos em Aberto</span>
                <h3 id="kpi-pedidos-abertos">0</h3>
                <div class="kpi-sub">Em fluxo operacional</div>
            </div>
            <div class="kpi-card">
                <span>Alertas de Estoque</span>
                <h3 id="kpi-estoque-critico">0</h3>
                <div class="kpi-sub warn">Itens com menos de 5 un.</div>
            </div>
        </div>

        <div class="panel-grid">
            <div class="card">
                <div class="card-header">
                    <h3>Capital Imobilizado em Estoque por Produto</h3>
                </div>
                <div id="estoque-chart-container">
                    <p style="color: var(--text-muted); font-size: 14px;">Carregando gráfico...</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3>Resumo da Base Corporativa</h3>
                </div>
                <table>
                    <tbody>
                        <tr>
                            <td style="color: var(--text-muted);">Clientes Ativos</td>
                            <td style="text-align: right; font-weight: 700;" id="resumo-clientes">0</td>
                        </tr>
                        <tr>
                            <td style="color: var(--text-muted);">SKUs Cadastrados</td>
                            <td style="text-align: right; font-weight: 700;" id="resumo-skus">0</td>
                        </tr>
                        <tr>
                            <td style="color: var(--text-muted);">Total de Pedidos</td>
                            <td style="text-align: right; font-weight: 700;" id="resumo-pedidos">0</td>
                        </tr>
                        <tr>
                            <td style="color: var(--text-muted);">Segurança da Sessão</td>
                            <td style="text-align: right;"><span class="tag tag-ok">JWT Ativo</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- ABA 2: PEDIDOS & ESTEIRA DE STATUS -->
    <section id="tab-pedidos" class="tab-section">
        <!-- CONTADORES DA ESTEIRA -->
        <div class="pipeline-grid">
            <div class="pipe-card p-feito">
                <span>1. Pedido Feito</span>
                <strong id="count-feito">0</strong>
            </div>
            <div class="pipe-card p-andamento">
                <span>2. Em Andamento</span>
                <strong id="count-andamento">0</strong>
            </div>
            <div class="pipe-card p-preparando">
                <span>3. Preparando</span>
                <strong id="count-preparando">0</strong>
            </div>
            <div class="pipe-card p-pronto">
                <span>4. Pedido Pronto</span>
                <strong id="count-pronto">0</strong>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Lançar Novo Pedido (Baixa Automática de Estoque)</h3>
            </div>

            <div id="pedido-alert" class="alert-msg"></div>

            <form class="inline-form" onsubmit="criarPedido(event)">
                <select id="ped-cliente" required>
                    <option value="">Selecione o cliente...</option>
                </select>
                <select id="ped-produto" required>
                    <option value="">Selecione o produto...</option>
                </select>
                <input type="number" id="ped-quantidade" min="1" value="1" placeholder="Qtd" required>
                <button type="submit" class="btn-primary">+ Registrar Pedido</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Cliente</th>
                        <th>Produto</th>
                        <th>Qtd</th>
                        <th>Total</th>
                        <th>Status Atual</th>
                        <th>Esteira Operacional</th>
                    </tr>
                </thead>
                <tbody id="tabela-pedidos-body"></tbody>
            </table>
        </div>
    </section>

    <!-- ABA 3: PRODUTOS & ESTOQUE -->
    <section id="tab-produtos" class="tab-section">
        <div class="card">
            <div class="card-header">
                <h3>Cadastrar Novo Produto no Catálogo</h3>
            </div>
            <form class="inline-form" onsubmit="criarProduto(event)">
                <input type="text" id="prod-nome" placeholder="Nome do produto (ex: Teclado Mecânico)" required>
                <input type="number" step="0.01" id="prod-preco" placeholder="Preço (R$)" required>
                <input type="number" id="prod-estoque" placeholder="Qtd em estoque" required>
                <button type="submit" class="btn-primary">+ Adicionar Produto</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Produto</th>
                        <th>Preço Unitário</th>
                        <th>Estoque</th>
                        <th>Situação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="tabela-produtos-body"></tbody>
            </table>
        </div>
    </section>

    <!-- ABA 4: CLIENTES -->
    <section id="tab-clientes" class="tab-section">
        <div class="card">
            <div class="card-header">
                <h3>Carteira de Clientes Corporativos</h3>
            </div>
            <form class="inline-form" onsubmit="criarCliente(event)">
                <input type="text" id="cli-nome" placeholder="Nome completo ou Razão Social" required>
                <input type="email" id="cli-email" placeholder="E-mail de contato" required>
                <button type="submit" class="btn-primary">+ Cadastrar Cliente</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                    </tr>
                </thead>
                <tbody id="tabela-clientes-body"></tbody>
            </table>
        </div>
    </section>
</main>

<script>
    const API_URL = "http://localhost:3000";
    const token = localStorage.getItem("techstore_token");

    if (!token) {
        window.location.href = "login.php";
    }

    const ESTEIRA_STATUS = ["Pedido Feito", "Em Andamento", "Preparando", "Pedido Pronto"];

    function authHeaders() {
        return {
            "Content-Type": "application/json",
            "Authorization": `Bearer ${token}`
        };
    }

    function logout() {
        localStorage.removeItem("techstore_token");
        localStorage.removeItem("techstore_user");
        window.location.href = "login.php";
    }

    function formatBRL(valor) {
        return Number(valor || 0).toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
    }

    function openTab(tabId, btnElement) {
        document.querySelectorAll(".tab-section").forEach(sec => sec.classList.remove("active"));
        document.querySelectorAll(".nav-item").forEach(btn => btn.classList.remove("active"));

        document.getElementById("tab-" + tabId).classList.add("active");
        if (btnElement) btnElement.classList.add("active");

        const titulos = {
            "visao-geral": "Visão Geral Executiva",
            "pedidos": "Gestão de Pedidos & Esteira",
            "produtos": "Catálogo & Controle de Estoque",
            "clientes": "Base de Clientes"
        };
        document.getElementById("page-title").textContent = titulos[tabId] || "TechStore ERP";
    }

    function mostrarAlertaPedido(msg, tipo) {
        const box = document.getElementById("pedido-alert");
        box.textContent = msg;
        box.className = "alert-msg " + tipo;
        setTimeout(() => { box.className = "alert-msg"; }, 4500);
    }

    async function carregarDadosERP() {
        try {
            const response = await fetch(`${API_URL}/erp/resumo`, {
                headers: authHeaders()
            });

            if (response.status === 401 || response.status === 403) {
                logout();
                return;
            }

            const data = await response.json();

            document.getElementById("sidebar-user-name").textContent = data.usuario.nome;
            document.getElementById("sidebar-user-email").textContent = data.usuario.email;
            document.getElementById("sidebar-user-role").textContent = data.usuario.cargo;

            document.getElementById("kpi-faturamento").textContent = formatBRL(data.kpis.faturamento_total);
            document.getElementById("kpi-ticket").textContent = formatBRL(data.kpis.ticket_medio);
            document.getElementById("kpi-pedidos-abertos").textContent = data.kpis.pedidos_abertos;
            document.getElementById("kpi-estoque-critico").textContent = data.kpis.itens_estoque_critico;
            document.getElementById("nav-badge-pedidos").textContent = data.kpis.pedidos_abertos;

            document.getElementById("resumo-clientes").textContent = data.kpis.total_clientes;
            document.getElementById("resumo-skus").textContent = data.produtos.length;
            document.getElementById("resumo-pedidos").textContent = data.kpis.total_pedidos;

            const alertBanner = document.getElementById("stock-alert-banner");
            if (data.alertas_reposicao.length > 0) {
                const nomes = data.alertas_reposicao.map(p => `${p.nome} (${p.estoque} un.)`).join(", ");
                document.getElementById("stock-alert-text").textContent = `⚠️ Alerta de Reposição: Estoque crítico em ${nomes}.`;
                alertBanner.style.display = "flex";
            } else {
                alertBanner.style.display = "none";
            }

            preencherSelectsPedido(data.clientes, data.produtos);
            renderizarGraficoEstoque(data.produtos);
            renderizarProdutos(data.produtos);
            renderizarClientes(data.clientes);
            renderizarPedidos(data.pedidos);
        } catch (err) {
            console.error("Erro ao carregar ERP:", err);
        }
    }

    function preencherSelectsPedido(clientes, produtos) {
        const selCli = document.getElementById("ped-cliente");
        const selProd = document.getElementById("ped-produto");

        selCli.innerHTML = '<option value="">Selecione o cliente...</option>' +
            clientes.map(c => `<option value="${c.id}">${c.nome} (${c.email})</option>`).join("");

        selProd.innerHTML = '<option value="">Selecione o produto...</option>' +
            produtos.map(p => `<option value="${p.id}" ${Number(p.estoque) <= 0 ? 'disabled' : ''}>${p.nome} — ${formatBRL(p.preco)} (${p.estoque} em estoque)</option>`).join("");
    }

    function renderizarGraficoEstoque(produtos) {
        const container = document.getElementById("estoque-chart-container");
        if (!produtos.length) {
            container.innerHTML = "<p style='color:var(--text-muted)'>Nenhum produto cadastrado.</p>";
            return;
        }

        const valores = produtos.map(p => Number(p.preco) * Number(p.estoque));
        const maxValor = Math.max(...valores, 1);

        container.innerHTML = produtos.map(p => {
            const totalItem = Number(p.preco) * Number(p.estoque);
            const pct = Math.round((totalItem / maxValor) * 100);
            return `
                <div class="bar-row">
                    <div class="bar-label">
                        <span>${p.nome} (${p.estoque} un.)</span>
                        <strong>${formatBRL(totalItem)}</strong>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: ${pct}%"></div>
                    </div>
                </div>
            `;
        }).join("");
    }

    function renderizarProdutos(produtos) {
        const tbody = document.getElementById("tabela-produtos-body");
        tbody.innerHTML = produtos.map(p => {
            const critico = Number(p.estoque) < 5;
            return `
                <tr>
                    <td>#${p.id}</td>
                    <td><strong>${p.nome}</strong></td>
                    <td>${formatBRL(p.preco)}</td>
                    <td>${p.estoque} un.</td>
                    <td>${critico ? '<span class="tag tag-low">Repor Estoque</span>' : '<span class="tag tag-ok">Normal</span>'}</td>
                    <td>
                        <button class="btn-sm" onclick="reporEstoque(${p.id}, '${p.nome}', ${p.preco}, ${p.estoque})">+5 Estoque</button>
                        <button class="btn-sm danger" onclick="excluirProduto(${p.id})">Excluir</button>
                    </td>
                </tr>
            `;
        }).join("");
    }

    function renderizarClientes(clientes) {
        const tbody = document.getElementById("tabela-clientes-body");
        tbody.innerHTML = clientes.map(c => `
            <tr>
                <td>#${c.id}</td>
                <td><strong>${c.nome}</strong></td>
                <td>${c.email}</td>
            </tr>
        `).join("");
    }

    function classeBadgeStatus(status) {
        if (status === "Pedido Feito") return "st-feito";
        if (status === "Em Andamento") return "st-andamento";
        if (status === "Preparando") return "st-preparando";
        return "st-pronto";
    }

    function renderizarPedidos(pedidos) {
        // Atualiza contadores da esteira
        document.getElementById("count-feito").textContent = pedidos.filter(p => p.status === "Pedido Feito").length;
        document.getElementById("count-andamento").textContent = pedidos.filter(p => p.status === "Em Andamento").length;
        document.getElementById("count-preparando").textContent = pedidos.filter(p => p.status === "Preparando").length;
        document.getElementById("count-pronto").textContent = pedidos.filter(p => p.status === "Pedido Pronto").length;

        const tbody = document.getElementById("tabela-pedidos-body");
        if (!pedidos.length) {
            tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; color:var(--text-muted);">Nenhum pedido registrado ainda.</td></tr>`;
            return;
        }

        tbody.innerHTML = pedidos.map(ped => {
            const statusAtual = ped.status || "Pedido Feito";
            const idxAtual = ESTEIRA_STATUS.indexOf(statusAtual);
            const proximoStatus = idxAtual >= 0 && idxAtual < ESTEIRA_STATUS.length - 1
                ? ESTEIRA_STATUS[idxAtual + 1]
                : null;

            const total = ped.valor_total || (Number(ped.produto_preco || 0) * Number(ped.quantidade || 1));

            return `
                <tr>
                    <td><strong>#${ped.id}</strong></td>
                    <td>${ped.cliente_nome || "Cliente #" + ped.cliente_id}</td>
                    <td>${ped.produto_nome || "Produto #" + ped.produto_id}</td>
                    <td>${ped.quantidade || 1} un.</td>
                    <td><strong>${formatBRL(total)}</strong></td>
                    <td><span class="tag ${classeBadgeStatus(statusAtual)}">${statusAtual}</span></td>
                    <td>
                        <div style="display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
                            ${proximoStatus
                                ? `<button class="btn-sm advance" onclick="alterarStatusPedido(${ped.id}, '${proximoStatus}')">Avançar → ${proximoStatus}</button>`
                                : `<span style="font-size:12px; color:var(--success);">✓ Concluído</span>`
                            }
                            <select class="status-select" onchange="alterarStatusPedido(${ped.id}, this.value)">
                                ${ESTEIRA_STATUS.map(st => `<option value="${st}" ${st === statusAtual ? 'selected' : ''}>${st}</option>`).join("")}
                            </select>
                        </div>
                    </td>
                </tr>
            `;
        }).join("");
    }

    async function criarPedido(e) {
        e.preventDefault();
        const cliente_id = document.getElementById("ped-cliente").value;
        const produto_id = document.getElementById("ped-produto").value;
        const quantidade = document.getElementById("ped-quantidade").value;

        const res = await fetch(`${API_URL}/pedidos`, {
            method: "POST",
            headers: authHeaders(),
            body: JSON.stringify({ cliente_id, produto_id, quantidade })
        });
        const data = await res.json();

        if (!res.ok) {
            mostrarAlertaPedido(data.mensagem || "Erro ao criar pedido.", "error");
            return;
        }

        mostrarAlertaPedido(data.mensagem, "success");
        e.target.reset();
        document.getElementById("ped-quantidade").value = 1;
        carregarDadosERP();
    }

    async function alterarStatusPedido(pedidoId, novoStatus) {
        const res = await fetch(`${API_URL}/pedidos/${pedidoId}/status`, {
            method: "PUT",
            headers: authHeaders(),
            body: JSON.stringify({ status: novoStatus })
        });
        if (res.ok) {
            carregarDadosERP();
        }
    }

    async function criarProduto(e) {
        e.preventDefault();
        const nome = document.getElementById("prod-nome").value;
        const preco = document.getElementById("prod-preco").value;
        const estoque = document.getElementById("prod-estoque").value;

        await fetch(`${API_URL}/produtos`, {
            method: "POST",
            headers: authHeaders(),
            body: JSON.stringify({ nome, preco, estoque })
        });
        e.target.reset();
        carregarDadosERP();
    }

    async function reporEstoque(id, nome, preco, estoqueAtual) {
        await fetch(`${API_URL}/produtos/${id}`, {
            method: "PUT",
            headers: authHeaders(),
            body: JSON.stringify({ nome, preco, estoque: Number(estoqueAtual) + 5 })
        });
        carregarDadosERP();
    }

    async function excluirProduto(id) {
        if (!confirm("Remover este produto do catálogo?")) return;
        await fetch(`${API_URL}/produtos/${id}`, {
            method: "DELETE",
            headers: authHeaders()
        });
        carregarDadosERP();
    }

    async function criarCliente(e) {
        e.preventDefault();
        const nome = document.getElementById("cli-nome").value;
        const email = document.getElementById("cli-email").value;

        await fetch(`${API_URL}/clientes`, {
            method: "POST",
            headers: authHeaders(),
            body: JSON.stringify({ nome, email })
        });
        e.target.reset();
        carregarDadosERP();
    }

    carregarDadosERP();
</script>

</body>
</html>