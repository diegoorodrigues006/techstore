<?php
// Busca o catálogo atualizado diretamente da API Node.js
$apiUrl = "http://localhost:3000/produtos";
$produtosJson = @file_get_contents($apiUrl);
$produtos = $produtosJson ? json_decode($produtosJson, true) : [];

// Lê o resumo gerencial gerado pelo módulo Python
$resumoPath = __DIR__ . "/relatorios/resumo_executivo.json";
$resumo = file_exists($resumoPath) ? json_decode(file_get_contents($resumoPath), true) : null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>TechStore - Catálogo e Cadastro</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 900px; margin: 2rem auto; padding: 0 1rem; background: #0f172a; color: #f8fafc; }
        h1, h2 { color: #38bdf8; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem; margin: 1.5rem 0; }
        .card { background: #1e293b; padding: 1.2rem; border-radius: 8px; border: 1px solid #334155; margin-bottom: 1rem; }
        .alerta { color: #fbbf24; font-weight: bold; }
        input { display: block; width: 100%; max-width: 350px; padding: 0.6rem; margin: 0.4rem 0 1rem; border-radius: 6px; border: 1px solid #475569; }
        button { padding: 0.7rem 1.4rem; border-radius: 6px; background: #0284c7; color: #fff; cursor: pointer; border: none; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Bem-vindo à TechStore</h1>

    <?php if ($resumo): ?>
    <div class="card">
        <h2>Indicadores de Estoque (Módulo Python)</h2>
        <p><strong>Produtos Cadastrados:</strong> <?php echo htmlspecialchars($resumo['total_produtos_cadastrados']); ?></p>
        <p><strong>Valor Imobilizado em Estoque:</strong> R$ <?php echo number_format($resumo['valor_total_estoque'], 2, ',', '.'); ?></p>
        <p class="alerta">⚠️ Estoque Crítico: <?php echo htmlspecialchars(implode(', ', $resumo['alerta_estoque_baixo']) ?: 'Nenhum'); ?></p>
    </div>
    <?php endif; ?>

    <h2>Catálogo em Tempo Real (API Node.js + MySQL)</h2>
    <?php if (empty($produtos)): ?>
        <div class="card">
            <p>⚠️ Não foi possível carregar os produtos. Verifique se a API Node.js está rodando na porta 3000.</p>
        </div>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($produtos as $item): ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($item['nome']); ?></h3>
                    <p>Preço: <strong>R$ <?php echo number_format((float)$item['preco'], 2, ',', '.'); ?></strong></p>
                    <p>Estoque: <?php echo (int)$item['estoque']; ?> un.</p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <hr>

    <div class="card">
        <h2>Cadastrar Novo Cliente</h2>
        <form action="validar.php" method="POST">
            <label>Nome:</label>
            <input type="text" name="nome" required>

            <label>E-mail:</label>
            <input type="email" name="email" required>

            <button type="submit">Cadastrar Cliente</button>
        </form>
    </div>
</body>
</html>