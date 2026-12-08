<?php
    namespace HelpDesk\Projeto;

    session_start();

    $clienteLogado = isset($_SESSION['cliente_codigo']);
    $tecnicoLogado = isset($_SESSION['tecnico_codigo']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Help Desk</title>

    <link rel="stylesheet" href="estilo/estilo.css">
</head>
<body>

    <h1>Bem-vindo ao HelpDesk!</h1>
    <?php if ($clienteLogado): ?>

        <h2>
            Olá, <?= htmlspecialchars($_SESSION['nome_cliente']) ?>!
        </h2>

        <h3>Área do Cliente</h3>

        <button onclick="location.href='Telas Clientes/AbrirChamado.php'">
            Abrir Chamado
        </button>

        <br><br>

        <button onclick="location.href='Telas Clientes/Chamados.php'">
            Consultar Chamados
        </button>

        <br><br>

        <a href="logout.php">Sair</a>

    <?php elseif ($tecnicoLogado): ?>

        <h2>
            Olá, <?= htmlspecialchars($_SESSION['nome_tecnico']) ?>!
        </h2>

        <h3>Área do Técnico</h3>

        <button onclick="location.href='Telas Clientes/AceitarChamado.php'">
            Aceitar Chamado
        </button>

        <br><br>

        <button onclick="location.href='Telas Clientes/RelatorioChamado.php'">
            Relatório de Chamado
        </button>

        <br><br>

        <a href="logout.php">Sair</a>

    <?php else: ?>

        <h2>Acesse sua conta</h2>

        <button onclick="location.href='index.php'">
            Login do Cliente
        </button>

        <br><br>

        <button onclick="location.href='Telas Clientes/cadastrarCliente.php'">
            Cadastrar Cliente
        </button>

    <?php endif; ?>

</body>
</html>
