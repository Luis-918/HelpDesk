<?php
    namespace HelpDesk\Projeto;

    use HelpDesk\Projeto\DAO\Conexao;

    session_start();

    require_once(__DIR__ . '/DAO/conexao.php');

    $conexao = new Conexao();
    $conn = $conexao->conectar();

    $mensagem = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])) {

        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if ($conn){

            //PRIMEIRO: VERIFICA SE É CLIENTE
            $sql = "SELECT codigo, nome, email, senha
                    FROM cliente
                    WHERE TRIM(email) = ?";

            $stmt = mysqli_prepare($conn, $sql);

            if ($stmt){

                mysqli_stmt_bind_param($stmt, "s", $email);
                mysqli_stmt_execute($stmt);

                $resultado = mysqli_stmt_get_result($stmt);
                $cliente = mysqli_fetch_assoc($resultado);

                mysqli_stmt_close($stmt);

                if ($cliente){

                    $senhaValida = password_verify(
                        $senha,
                        $cliente['senha']
                    ) || hash_equals(
                        (string)$cliente['senha'],
                        $senha
                    );

                    if ($senhaValida){

                        session_regenerate_id(true);

                        //SESSÃO DO CLIENTE
                        unset(
                            $_SESSION['tecnico_codigo'],
                            $_SESSION['nome_tecnico']
                        );

                        $_SESSION['cliente_codigo'] = $cliente['codigo'];
                        $_SESSION['nome_cliente'] = $cliente['nome'];
                        $_SESSION['email_cliente'] = $cliente['email'];

                        header("Location: index.php");
                        exit;

                    }else{
                        $mensagem = "Senha incorreta!";
                    }//fim do if

                }else{

                    //SEGUNDO: VERIFICA SE É TÉCNICO
                    $sqlTecnico = "SELECT codigo, nome, email, senha
                                FROM tecnico
                                WHERE TRIM(email) = ?";

                    $stmtTecnico = mysqli_prepare($conn, $sqlTecnico);

                    if ($stmtTecnico){

                        mysqli_stmt_bind_param($stmtTecnico, "s", $email);
                        mysqli_stmt_execute($stmtTecnico);

                        $resultadoTecnico = mysqli_stmt_get_result($stmtTecnico);
                        $tecnico = mysqli_fetch_assoc($resultadoTecnico);

                        mysqli_stmt_close($stmtTecnico);

                        if ($tecnico){

                            $senhaValida = password_verify(
                                $senha,
                                $tecnico['senha']
                            ) || hash_equals(
                                (string)$tecnico['senha'],
                                $senha
                            );

                            if ($senhaValida){

                                session_regenerate_id(true);

                                //SESSÃO DO TÉCNICO
                                unset(
                                    $_SESSION['cliente_codigo'],
                                    $_SESSION['nome_cliente'],
                                    $_SESSION['email_cliente']
                                );

                                $_SESSION['tecnico_codigo'] = $tecnico['codigo'];
                                $_SESSION['nome_tecnico'] = $tecnico['nome'];

                                header("Location: index.php");
                                exit;

                            }else{
                                $mensagem = "Senha incorreta!";
                            }//fim do if

                        }else{
                            $mensagem = "Usuário não encontrado!";
                        }//fim do if

                    }else{
                        $mensagem = "Erro ao preparar consulta do técnico.";
                    }//fim do if
                }//fim do if

            }else{
                $mensagem = "Erro ao preparar consulta do cliente.";
            }//fim do if

        }else{
            $mensagem = "Erro ao conectar com o banco de dados.";
        }//fim do if
    }//fim do if
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - HelpDesk</title>

    <link rel="stylesheet" href="estilo/login.css">
</head>

<body class="tela-login">

    <div class="caixa-login">

        <h1>Login</h1>

        <?php if ($mensagem !== ""): ?>
            <p><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form action="" method="POST">

            <input
                type="email"
                name="email"
                placeholder="Email"
                required
            >

            <input
                type="password"
                name="senha"
                placeholder="Senha"
                required
            >

            <button type="submit" name="enviar">
                Enviar
            </button>

        </form>

    </div>

</body>
</html>
