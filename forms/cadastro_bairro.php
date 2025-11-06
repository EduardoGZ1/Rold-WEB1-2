<?php
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $cidade_id = $_POST['cidade_id'];

    $sql = "INSERT INTO bairros (nome, cidade_id) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([$nome, $cidade_id]);
        echo "<p style='color: green;'>Bairro cadastrado com sucesso!</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>Erro ao cadastrar bairro: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Cadastro de Bairro</title>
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

        .cidade-grupo {
            display: none;
        }
    </style>
    <script>
        function atualizarCidades() {
            var estado = document.getElementById('estado_id');
            var cidadeGrupos = document.getElementsByClassName('cidade-grupo');

            for (var i = 0; i < cidadeGrupos.length; i++) {
                cidadeGrupos[i].style.display = 'none';
                var cidadesNoGrupo = cidadeGrupos[i].getElementsByTagName('option');
                for (var j = 0; j < cidadesNoGrupo.length; j++) {
                    cidadesNoGrupo[j].disabled = true;
                }
            }

            var grupoSelecionado = document.getElementById('cidade-grupo-' + estado.value);
            if (grupoSelecionado) {
                grupoSelecionado.style.display = 'block';
                var cidadesNoGrupo = grupoSelecionado.getElementsByTagName('option');
                for (var j = 0; j < cidadesNoGrupo.length; j++) {
                    cidadesNoGrupo[j].disabled = false;
                }
            }
        }
    </script>
</head>

<body>
    <h2>Cadastro de Bairro</h2>
    <form method="POST">
        <div class="form-group">
            <label for="nome">Nome do Bairro:</label>
            <input type="text" id="nome" name="nome" required>
        </div>

        <div class="form-group">
            <label for="estado_id">Estado:</label>
            <select id="estado_id" onchange="atualizarCidades()" required>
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

        <div class="form-group">
            <label for="cidade_id">Cidade:</label>
            <select id="cidade_id" name="cidade_id" required>
                <option value="">Selecione primeiro um estado</option>
                <?php
                $sql = "SELECT c.id, c.nome, c.estado_id 
                        FROM cidades c 
                        JOIN estados e ON c.estado_id = e.id 
                        ORDER BY e.uf, c.nome";
                $stmt = $pdo->query($sql);

                $cidadesPorEstado = [];
                while ($row = $stmt->fetch()) {
                    if (!isset($cidadesPorEstado[$row['estado_id']])) {
                        $cidadesPorEstado[$row['estado_id']] = [];
                    }
                    $cidadesPorEstado[$row['estado_id']][] = $row;
                }

                foreach ($cidadesPorEstado as $estado_id => $cidades) {
                    echo "<div id='cidade-grupo-{$estado_id}' class='cidade-grupo'>";
                    foreach ($cidades as $cidade) {
                        echo "<option value='" . $cidade['id'] . "' disabled>" .
                            htmlspecialchars($cidade['nome']) . "</option>";
                    }
                    echo "</div>";
                }
                ?>
            </select>
        </div>

        <button type="submit">Cadastrar</button>
    </form>

    <h3>Bairros Cadastrados</h3>
    <?php
    $sql = "SELECT b.nome as bairro_nome, c.nome as cidade_nome, e.nome as estado_nome, e.uf 
            FROM bairros b 
            JOIN cidades c ON b.cidade_id = c.id 
            JOIN estados e ON c.estado_id = e.id 
            ORDER BY e.uf, c.nome, b.nome";
    $stmt = $pdo->query($sql);

    if ($stmt->rowCount() > 0) {
        echo "<ul>";
        while ($row = $stmt->fetch()) {
            echo "<li>" . htmlspecialchars($row['bairro_nome']) .
                " - " . htmlspecialchars($row['cidade_nome']) .
                " - " . htmlspecialchars($row['estado_nome']) .
                " (" . htmlspecialchars($row['uf']) . ")</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Nenhum bairro cadastrado.</p>";
    }
    ?>

    <p><a href="../index.php">Voltar para o início</a></p>
</body>

</html>