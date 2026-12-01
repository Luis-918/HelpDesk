<?php
    namespace HelpDesk\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/atualizar.php');

    use HelpDesk\Projeto\DAO\Conexao;
    use HelpDesk\Projeto\DAO\atualizar;

    $conexao = new Conexao();
    $atualizar = new atualizar();
    $mensagem = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar funcionário</title>
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>
<body>
    <h1>Atualizar Funcionário</h1>
    <form method="POST">
        <label>Código: </label>
        <input type="text" name="codigo" id="codigo"/><br><br>

        <label>Escolha uma das opções abaixo: </label>
        <select name="campo" id="campo">
            <option value="nome">Nome</option>
            <option value="CPF">CPF</option>
            <option value="telefone">Telefone</option>
            <option value="email">Email</option>
            <option value="senha">Senha</option>
            <option value="empresa">Empresa</option>
            <option value="data_cadastro">Data de Cadastro</option>
        </select><br><br>

        <label>Novo Dado: </label>
        <input type="text" name="novoDado" id="novoDado"/><br><br>

        <button>Atualizar
            <?php 
                if(isset($_POST['codigo'])){
                    $codigo   = $_POST['codigo'];
                    $campo    = $_POST['campo'];
                    $novoDado = $_POST['novoDado'];

                    $mensagem = $atualizar->atualizarfuncionario($conexao, 
                                                                    $codigo, 
                                                                    $campo, 
                                                                    $novoDado);
                }
            ?>
        </button>
    </form>
    <?php 
        if(isset($_POST['codigo'])){
            echo $mensagem;
        }else{
            echo "Preencha os campos!";
        }
    ?>
    <br><br>
    <button><a href="../index.php">Voltar</a></button>
</body>
</html>