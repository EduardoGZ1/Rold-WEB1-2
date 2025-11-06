<?php
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $estado_id = $_POST['estado_id'];

    $sql = "INSERT INTO cidades (nome, estado_id) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([$nome, $estado_id]);
        echo "<p style='color: green;'>Cidade cadastrada com sucesso!</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>Erro ao cadastrar cidade: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Cadastro de Cidade</title>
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

        input[type="text"],
        select {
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
    <h2>Cadastro de Cidade</h2>
    <form method="POST">
        <div class="form-group">
            <label for="nome">Nome da Cidade:</label>
            <input type="text" id="nome" name="nome" required>
        </div>

        <div class="form-group">
            <label for="estado_id">Estado:</label>
            <select id="estado_id" name="estado_id" required>
                <option value="">Selecione um estado</option>
                <?php
                $sql = "SELECT id, nome, uf FROM estados ORDER BY nome";
                $stmt = $pdo->query($sql);
                while ($row = $stmt->fetch()) {
                    echo "<option value='" . $row['id'] . "'>" .
                        htmlspecialchars($row['nome']) . " (" . htmlspecialchars($row['uf']) . ")</option>";
                }
                ?>
            </select>
        </div>

        <button type="submit">Cadastrar</button>
    </form>

    <h3>Cidades Cadastradas</h3>
    <?php
    $sql = "SELECT c.nome as cidade_nome, e.nome as estado_nome, e.uf 
            FROM cidades c 
            JOIN estados e ON c.estado_id = e.id 
            ORDER BY e.uf, c.nome";
    $stmt = $pdo->query($sql);

    if ($stmt->rowCount() > 0) {
        echo "<ul>";
        while ($row = $stmt->fetch()) {
            echo "<li>" . htmlspecialchars($row['cidade_nome']) .
                " - " . htmlspecialchars($row['estado_nome']) .
                " (" . htmlspecialchars($row['uf']) . ")</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Nenhuma cidade cadastrada.</p>";
    }
    ?>

    <p><a href="../index.php">Voltar para o início</a></p>
</body>

</html>