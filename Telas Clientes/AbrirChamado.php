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
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LM Solutions - Abrir Chamado</title>
    <link rel="stylesheet" href="../assets/css/estilo.css">
</head>
<body>

<header class="topo">
    <div class="logo">
        <strong>LM</strong> | <span>LM SOLUTIONS</span>
    </div>

    <nav>
        <a href="teste1.php" class="ativo">⌂ INÍCIO</a>
        <a href="teste2.php">▣ MEUS CHAMADOS</a>
        <a href="sobre.php">ⓘ SOBRE</a>
    </nav>

    <div class="usuario">👤 Olá, Funcionário ⌄</div>
</header>

<main class="conteudo">

    <section class="formulario">
        <div class="titulo">
            <div class="icone">▣</div>
            <div>
                <h1>Abrir Chamado</h1>
                <p>Descreva seu problema e nossa equipe irá te ajudar o mais rápido possível!</p>
            </div>
        </div>

        <hr>

        <form action="" method="POST">

            <label for="categoria">Categoria</label>

            <select name="categoria" id="categoria" required>

                <option value="">Selecione uma categoria...</option>

                <?php while ($categoria = mysqli_fetch_assoc($resultado)) { ?>
                    <option value="<?= $categoria['codigo'] ?>">
                        <?= htmlspecialchars($categoria['nome']) ?>
                    </option>
                <?php } ?>

            </select>

            <<label for="relatorio">Relatório</label>

            <textarea
                name="relatorio"
                id="relatorio"
                placeholder="Explique o que está acontecendo..."
                required></textarea>

            <label for="imagem">Anexar Imagem (opcional)</label>

            <input type="file"
                   name="imagem"
                   id="imagem"
                   accept="image/png,image/jpeg,image/webp">

            <button type="submit">
                ➤ Enviar Chamado
            </button>

        </form>
    </section>

    <aside class="painel">
        <h2>Meus chamados</h2>

        <div class="chamado">
            <span class="status aguardando">Aguardando Atendimento</span>
            <strong>ID DO CHAMADO: 113001</strong>
            <p>Acesso ao sistema</p>
            <small>Descrição: Não consigo acessar o sistema</small>
            <button type="button">Ver</button>
        </div>

        <div class="chamado resolvido">
            <span class="status concluido">Resolvido</span>
            <strong>ID DO CHAMADO: 113004</strong>
            <p>Erro no Wi-Fi</p>
            <small>Descrição: Não consigo conectar no Wi-Fi</small>
            <button type="button">Ver</button>
        </div>

    </aside>

</main>

<footer></footer>

</body>
</html>
