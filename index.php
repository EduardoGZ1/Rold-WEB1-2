<?php
require_once 'config/database.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Sistema de Cadastro</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.6;
            text-align: center;
        }

        .menu {
            list-style: none;
            padding: 0;
            align-content: center;
            text-align: center;
            justify-content: center;
            justify-items: center;
        }

        .menu li {
            margin-bottom: 10px;
        }

        .menu a {
            text-decoration: none;
            color: #0066cc;
            padding: 5px 10px;
        }

        .menu a:hover {
            background-color: #f0f0f0;
        }

        h1 {
            color: #333;
        }
    </style>
</head>

<body>
    <h1>Sistema de Cadastro</h1>

    <h2>Menu Principal</h2>
    <ul class="menu">
        <li><a href="forms/cadastro_estado.php">Cadastrar Estado</a></li>
        <li><a href="forms/cadastro_cidade.php">Cadastrar Cidade</a></li>
        <li><a href="forms/cadastro_bairro.php">Cadastrar Bairro</a></li>
        <li><a href="reports/relatorio_estados.php">Relatório de Estados</a></li>
        <li><a href="reports/relatorio_cidades.php">Relatório de Cidades</a></li>
        <li><a href="reports/relatorio_bairros.php">Relatório de Bairros</a></li>
        <li><a href="reports/relatorio_geral.php">Relatório Geral</a></li>
    </ul>
</body>

</html>