<?php
require_once '../config/database.php';

// Processar o formulário quando enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $uf = $_POST['uf'];

    $sql = "INSERT INTO estados (nome, uf) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([$nome, $uf]);
        echo "<p style='color: green;'>Estado cadastrado com sucesso!</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>Erro ao cadastrar estado: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Cadastro de Estado</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"] {
            padding: 5px;
            width: 300px;
        }

        button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>
    <h2>Cadastro de Estado</h2>
    <form method="POST">
        <div class="form-group">
            <label for="nome">Nome do Estado:</label>
            <input type="text" id="nome" name="nome" required>
        </div>

        <div class="form-group">
            <label for="uf">UF:</label>
            <input type="text" id="uf" name="uf" maxlength="2" required>
        </div>

        <button type="submit">Cadastrar</button>
    </form>

    <h3>Estados Cadastrados</h3>
    <?php
    $sql = "SELECT * FROM estados ORDER BY nome";
    $stmt = $pdo->query($sql);

    if ($stmt->rowCount() > 0) {
        echo "<ul>";
        while ($row = $stmt->fetch()) {
            echo "<li>" . htmlspecialchars($row['nome']) . " (" . htmlspecialchars($row['uf']) . ")</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Nenhum estado cadastrado.</p>";
    }
    ?>

    <p><a href="../index.php">Voltar para o início</a></p>
</body>

</html>