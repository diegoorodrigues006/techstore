<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);

    if (empty($nome) || empty($email)) {
        echo "Preencha todos os campos! <a href='index.php'>Voltar</a>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "E-mail inválido! <a href='index.php'>Voltar</a>";
    } else {
        $conn = new mysqli("localhost", "root", "", "techstore", 3306);
        
        // Prepared Statement para evitar SQL Injection
        $stmt = $conn->prepare("INSERT INTO Clientes (nome, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nome, $email);

        if ($stmt->execute()) {
            echo "Olá, " . htmlspecialchars($nome) . "! Seu e-mail (" . htmlspecialchars($email) . ") foi cadastrado com sucesso.<br><br>";
            echo "<a href='index.php'>Voltar para a loja</a>";
        } else {
            echo "Erro ao cadastrar: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    }
}
?>