<?php
require_once '../config/database.php';

$stats = [
    'total_estados' => $pdo->query("SELECT COUNT(*) FROM estados")->fetchColumn(),
    'total_cidades' => $pdo->query("SELECT COUNT(*) FROM cidades")->fetchColumn(),
    'total_bairros' => $pdo->query("SELECT COUNT(*) FROM bairros")->fetchColumn(),
];

$sql_estados = "SELECT e.nome, e.uf, 
                COUNT(DISTINCT c.id) as total_cidades,
                COUNT(DISTINCT b.id) as total_bairros
                FROM estados e
                LEFT JOIN cidades c ON e.id = c.estado_id
                LEFT JOIN bairros b ON c.id = b.cidade_id
                GROUP BY e.id
                ORDER BY total_cidades DESC, total_bairros DESC";
$stmt_estados = $pdo->query($sql_estados);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Relatório Geral</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .stats {
            margin-bottom: 30px;
        }

        .stats p {
            margin: 5px 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 30px;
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

        h3 {
            color: #333;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <h2>Relatório Geral do Sistema</h2>

    <div class="stats">
        <h3>Estatísticas Gerais</h3>
        <p><strong>Total de Estados:</strong> <?php echo $stats['total_estados']; ?></p>
        <p><strong>Total de Cidades:</strong> <?php echo $stats['total_cidades']; ?></p>
        <p><strong>Total de Bairros:</strong> <?php echo $stats['total_bairros']; ?></p>
    </div>

    <h3>Estados, Cidades e Bairros</h3>
    <table>
        <thead>
            <tr>
                <th>Estado</th>
                <th>UF</th>
                <th>Quantidade de Cidades</th>
                <th>Quantidade de Bairros</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $stmt_estados->fetch()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['nome']); ?></td>
                    <td><?php echo htmlspecialchars($row['uf']); ?></td>
                    <td><?php echo $row['total_cidades']; ?></td>
                    <td><?php echo $row['total_bairros']; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a href="../index.php" class="back-link">Voltar para o início</a>
</body>

</html>