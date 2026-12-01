<?php
    namespace HelpDesk\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/consultar.php');

    use HelpDesk\Projeto\DAO\Conexao;
    use HelpDesk\Projeto\DAO\Consultar;

    $conexao = new Conexao();
    $consultar = new Consultar();
    $mensagem = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar cliente</title>
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>
<body>
    <h1>Consultar Funcionário</h1>
    <form method="POST">
        <label>Informe o código que deseja procurar</label>
        <input type="text" id="codigo" name="codigo"/>
        <button type="submit">Consultar
            <?php
                if(isset($_POST['codigo'])){
                    $mensagem = $consultar->consultarfuncionario($conexao,$_POST['codigo']);
                }
            ?>
        </button>
    </form>
    <?php
        if(isset($_POST['codigo'])){
            echo $mensagem;
        }else{
            echo "Preencha o código";
        }
    ?>
    <Br><br>
    <button><a href="../index.php">Voltar</a></button>
</body>
</html>