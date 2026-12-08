<?php
    namespace HelpDesk\Projeto\TelasClientes;

    session_start();

    require_once('../DAO/conexao.php');
    require_once('../DAO/cadastrar.php');

    use HelpDesk\Projeto\DAO\Conexao;
    use HelpDesk\Projeto\DAO\Cadastrar;

    if (!isset($_SESSION['cliente_codigo'])){
        header("Location: ../index.php");
        exit;
    }//fim do if

    $conexao = new Conexao();
    $cadastrar = new Cadastrar();

    $mensagem = "";

    $cliente_codigo = (int) $_SESSION['cliente_codigo'];
    $nome_funcionario = $_SESSION['nome_cliente'];

    $conn = $conexao->conectar();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $conn){

        $categoria_codigo = (int)($_POST['categoria'] ?? 0);
        $relatorio = trim($_POST['relatorio'] ?? '');

        if ($categoria_codigo > 0 && $relatorio !== ""){

            $mensagem = strip_tags(
                $cadastrar->cadastrarChamado(
                    $conexao,
                    $relatorio,
                    $categoria_codigo,
                    $cliente_codigo
                )
            );

        }else{
            $mensagem = "Preencha a categoria e o relatório.";
        }//fim do if
    }//fim do if

    $resultado = $conn
        ? mysqli_query(
            $conn,
            "SELECT codigo, nome FROM categoria ORDER BY nome ASC"
        )
        : false;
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
        <a href="AbrirChamado.php">⌂ INÍCIO</a>
        <a href="Chamados.php" class="ativo">▣ CHAMADOS</a>
        <a href="sobre.php">ⓘ SOBRE</a>
    </nav>

    <div class="usuario">
        👤 Olá, <?= htmlspecialchars($nome_funcionario) ?>

        <a href="../logout.php">Sair</a>
    </div>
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

        <?php if ($mensagem !== ""): ?>
            <p class="aviso"><?= htmlspecialchars($mensagem) ?></p>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">

            <label for="categoria">Categoria</label>

            <select name="categoria" id="categoria" required>
                <option value="">Selecione uma categoria...</option>

                <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
                    <?php while ($categoria = mysqli_fetch_assoc($resultado)): ?>
                        <option value="<?= htmlspecialchars((string)$categoria['codigo']) ?>">
                            <?= htmlspecialchars($categoria['nome']) ?>
                        </option>
                    <?php endwhile; ?>
                <?php endif; ?>
            </select>

            <label for="relatorio">Relatório</label>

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