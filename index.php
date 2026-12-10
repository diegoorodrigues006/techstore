<?php
// Ligação ao MySQL criado no XAMPP
$conn = new mysqli("localhost", "root", "", "techstore", 3306);

if ($conn->connect_error) {
    die("Erro na ligação ao banco: " . $conn->connect_error);
}

$sql = "SELECT id, nome, preco, estoque FROM Produtos";
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>TechStore - Catálogo e Cadastro</title>
</head>
<body>
    <h1>Bem-vindo à TechStore</h1>

    <h2>Catálogo em Tempo Real (MySQL)</h2>
    <ul>
        <?php while ($item = $resultado->fetch_assoc()): ?>
            <li>
                <strong><?php echo htmlspecialchars($item['nome']); ?></strong> — 
                R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?> 
                (Estoque: <?php echo $item['estoque']; ?> un.)
            </li>
        <?php endwhile; ?>
    </ul>

    <hr>

    <h2>Cadastrar Novo Cliente</h2>
    <form action="validar.php" method="POST">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" required><br><br>

        <button type="submit">Cadastrar Cliente</button>
    </form>
</body>
</html>
<?php $conn->close(); ?>