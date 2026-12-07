<?php
    namespace HelpDesk\Projeto;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HelpDesk</title>
    <link rel="stylesheet" href="estilo/login.css">
</head>
<body class="tela-login">

    <div class="caixa-login">
        <h1>Login</h1>
        <form action="index.php" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit" name="enviar">Enviar</button>
        </form>
    </div>

</body>
</html>