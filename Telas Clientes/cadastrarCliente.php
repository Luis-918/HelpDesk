<?php
    namespace HelpDesk\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/cadastrar.php');

    use HelpDesk\Projeto\DAO\Conexao;
    use HelpDesk\Projeto\DAO\Cadastrar;

    $conexao = new Conexao();
    $cadastrar = new Cadastrar();

    $mensagem = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){

        $nome          = trim($_POST['nome'] ?? '');
        $CPF           = (int)($_POST['CPF_CNPJ'] ?? 0);
        $telefone      = trim($_POST['telefone'] ?? '');
        $email         = trim($_POST['email'] ?? '');
        $senha         = $_POST['senha'] ?? '';
        $empresa       = trim($_POST['empresa'] ?? '');
        $data_cadastro = $_POST['data_cadastro1'] ?? '';

        if(
            $nome !== '' &&
            $CPF > 0 &&
            $telefone !== '' &&
            filter_var($email, FILTER_VALIDATE_EMAIL) &&
            $senha !== '' &&
            $empresa !== '' &&
            $data_cadastro !== ''
        ){

            $mensagem = $cadastrar->cadastrarCliente(
                $conexao,
                $nome,
                $CPF,
                $telefone,
                $email,
                $senha,
                $empresa,
                $data_cadastro
            );

        }else{
            $mensagem = "Preencha todos os campos corretamente!";
        }//fim do if
    }//fim do if
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastrar Cliente</title>

    <link rel="stylesheet" href="../estilo/estilo.css">
</head>

<body>

<div id="container-cliente">

    <h1>Cadastrar Cliente</h1>

    <?php if ($mensagem !== ""): ?>
        <p><?= htmlspecialchars($mensagem) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <br><br>

        <label>CPF/CNPJ:</label>
        <input type="text" name="CPF_CNPJ" required>

        <br><br>

        <label>Telefone:</label>
        <input type="text" name="telefone" required>

        <br><br>

        <label>Email:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Senha:</label>
        <input type="password" name="senha" required>

        <br><br>

        <label>Empresa:</label>
        <input type="text" name="empresa" required>

        <br><br>

        <label>Data de Cadastro:</label>
        <input type="date" name="data_cadastro1" required>

        <br><br>

        <button type="submit">
            Cadastrar
        </button>

    </form>

    <br><br>

    <button type="button" onclick="window.location.href='../index.php'">
        Voltar
    </button>

</div>

</body>
</html>
