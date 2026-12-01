<?php
    namespace HelpDesk\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/cadastrar.php');

    use HelpDesk\Projeto\DAO\Conexao;
    use HelpDesk\Projeto\DAO\Cadastrar;

    $conexao = new Conexao();
    $cadastrar = new Cadastrar();
    $mensagem = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Funcionário</title>
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>
<body>
    <div id="container-funcionario">
    <h1>Cadastrar Funcionário</h1>
    <form method="POST">
        <label>Nome: </label>
        <input type="text" id="nome" name="nome"/><br><br>

        <label>CPF/CNPJ: </label>
        <input type="text" id="CPFCNPJ" name="CPFCNPJ"/><br><br>

        <label>Telefone: </label>
        <input type="text" id="telefone" name="telefone"/><br><br>

        <label>Email: </label>
        <input type="text" id="email" name="email"/><br><br>

        <label>Senha: </label>
        <input type="text" id="senha" name="senha"/><br><br>

        <label>Empresa: </label>
        <input type="text" id="empresa" name="empresa"/><br><br>
        
        <label>Data de Cadastro: </label>
        <input type="date" id="data_cadastro1" name="data_cadastro1"/><br><br>

        <button type="submit">Cadastrar
            <?php
                if(isset($_POST['nome'])){
                    $nome          = $_POST['nome'];
                    $CPF           = $_POST['CPF'];
                    $telefone      = $_POST['telefone'];    
                    $email         = $_POST['email'];
                    $senha         = $_POST['senha'];
                    $empresa       = $_POST['empresa'];
                    $data_cadastro = $_POST['data_cadastro1']; 

                    $mensagem = $cadastrar->cadastrarfuncionario($conexao,
                                                                    $nome,
                                                                    $CPF,
                                                                    $telefone,
                                                                    $email,
                                                                    $senha,
                                                                    $empresa,
                                                                    $data_cadastro);
                }
            ?>
        </button>
    </form>
    <?php
        if(isset($_POST['nome'])){
            echo $mensagem;
        }else{
            echo "<br>Preencha os campos!";
        }
    ?>
    <br><br>
    <button><a href="../index.php">Voltar</a></button>
    </div>
</body>
</html>