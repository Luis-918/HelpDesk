<?php
    namespace HelpDesk\Projeto;

    session_start();

    $nomeUsuario = '';
    $tipoUsuario = '';

    if (isset($_SESSION['cliente_codigo'])){

        $nomeUsuario = $_SESSION['nome_cliente'];
        $tipoUsuario = 'Cliente';

    }elseif (isset($_SESSION['tecnico_codigo'])){

        $nomeUsuario = $_SESSION['nome_tecnico'];
        $tipoUsuario = 'Técnico';

    }elseif (isset($_SESSION['usuario_codigo'])){

        $nomeUsuario = $_SESSION['nome_usuario'];
        $tipoUsuario = 'Administrador';

    }//fim do if
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help Desk</title>
    <link rel="stylesheet" href="estilo/estilo.css">
</head> 
<body>

    <?php if ($nomeUsuario !== ''): ?>

        <div class="usuario-logado">
            👤 Usuário: <?= htmlspecialchars($nomeUsuario) ?>
            |
            Tipo: <?= htmlspecialchars($tipoUsuario) ?>

            <a href="logout.php">Sair</a>
        </div>

    <?php else: ?>
        <div class="usuario-logado">
            Nenhum usuário conectado.
            <a href="login.php">Entrar</a>
        </div>
    <?php endif; ?>

    <h1>Bem-Vindo!</h1><br><br><br>
    <button><a href="Telas Clientes/cadastrarCliente.php">Cadastrar cliente</a></button><br><br>
    <button><a href="Telas Clientes/consultarCliente.php">Consultar cliente</a></button><br><br>
    <button><a href="Telas Clientes/atualizarCliente.php">Atualizar cliente</a></button><br><br>
    <button><a href="Telas Clientes/excluirCliente.php">Excluir cliente</a></button><br><br>
    <button><a href="Telas Funcionarios/cadastrarFuncionario.php">Cadastrar funcionário</a></button><br><br>
    <button><a href="Telas Funcionarios/consultarFuncionario.php">Consultar funcionário</a></button><br><br>
    <button><a href="Telas Funcionarios/atualizarFuncionario.php">Atualizar funcionário</a></button><br><br>
    <button><a href="Telas Funcionarios/excluirFuncionario.php">Excluir funcionário</a></button><br><br>


    <br><br><button><a href="Telas Clientes/AbrirChamado.php">Abrir Chamado</a></button><br><br>
    <button><a href="Telas Clientes/Chamados.php">Consultar Chamados</a></button><br><br>
    <button><a href="Telas Clientes/RelatorioChamado.php">Relatório de Chamado</a></button><br><br>
    <button><a href="Telas Clientes/AceitarChamado.php">Aceitar Chamado</a></button><br><br>


</body>
</html>