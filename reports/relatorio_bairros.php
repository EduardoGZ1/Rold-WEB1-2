<?php
require_once '../config/database.php';

$sql = "SELECT 
            b.nome as bairro_nome,
            b.created_at,
            c.nome as cidade_nome,
            e.nome as estado_nome,
            e.uf
        FROM bairros b 
        JOIN cidades c ON b.cidade_id = c.id 
        JOIN estados e ON c.estado_id = e.id 
        ORDER BY e.uf, c.nome, b.nome";
$stmt = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Relatório de Bairros</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .back-link {
            margin-top: 20px;
            display: block;
        }

        .summary {
            margin-bottom: 20px;
        }

        .summary p {
            margin: 5px 0;
        }
    </style>
</head>

<body>
    <h2>Relatório de Bairros</h2>

    <?php
    // Contagem total de bairros
    $total_bairros = $pdo->query("SELECT COUNT(*) FROM bairros")->fetchColumn();
    ?>

    <div class="summary">
        <p><strong>Total de Bairros Cadastrados:</strong> <?php echo $total_bairros; ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Bairro</th>
                <th>Cidade</th>
                <th>Estado</th>
                <th>UF</th>
                <th>Data de Cadastro</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $stmt->fetch()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['bairro_nome']); ?></td>
                    <td><?php echo htmlspecialchars($row['cidade_nome']); ?></td>
                    <td><?php echo htmlspecialchars($row['estado_nome']); ?></td>
                    <td><?php echo htmlspecialchars($row['uf']); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a href="../index.php" class="back-link">Voltar para o início</a>
</body>

</html>