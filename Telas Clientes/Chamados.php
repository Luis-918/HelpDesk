<?php
    namespace HelpDesk\Projeto\TelasClientes;

    session_start();

    require_once('../DAO/conexao.php');
    require_once('../DAO/consultar.php');

    use HelpDesk\Projeto\DAO\Conexao;
    use HelpDesk\Projeto\DAO\Consultar;

    if (!isset($_SESSION['cliente_codigo'])) {
        header("Location: ../index.php");
        exit;
    }//fim do if

    $conexao = new Conexao();
    $consultar = new Consultar();

    $mensagem = "";

    $clienteCodigo = (int) $_SESSION['cliente_codigo'];
    $nome_funcionario = $_SESSION['nome_cliente'];

    $porPagina = 3;

    $paginaAtual = isset($_GET['pagina'])
        ? max(1, (int)$_GET['pagina'])
        : 1;

    $offset = ($paginaAtual - 1) * $porPagina;

    $chamados = $consultar->listarChamados(
        $conexao,
        $porPagina,
        $offset,
        $clienteCodigo
    );
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LM Solutions - Chamados</title>
    <link rel="stylesheet" href="../assets/css/chamados.css">
</head>
<body>

    <!--CABEÇALHO-->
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
            👤 Olá, <?= htmlspecialchars($nome_funcionario)?>

            <a href="../logout.php">Sair</a>
        </div>
    </header>


    <!--CONTEÚDO PRINCIPAL-->
    <main class="conteudo">

        <!--PAINEL DE CHAMADOS-->
        <section class="painel-chamados">
            <div class="titulo-painel">
                <div class="icone">▣</div>
                <h1>Chamados</h1>
            </div>

            <hr>

            <?php if (empty($chamados)): ?>
                <p>Nenhum chamado encontrado.</p>
            <?php else: ?>
                <?php foreach ($chamados as $chamado): ?>
                    <?php
                        $condicaoLower = mb_strtolower($chamado['condicao'] ?? '', 'UTF-8');

                        if (str_contains($condicaoLower, 'resolvido')){
                            $classeCard = 'resolvido';
                            $classeStatus = 'concluido';
                        }elseif (str_contains($condicaoLower, 'andamento')){
                            $classeCard = 'andamento';
                            $classeStatus = 'em-andamento';
                        }else{
                            $classeCard = 'aguardando';
                            $classeStatus = 'aguardando-status';
                        }//fim do if

                        $dataFormatada = !empty($chamado['data_abertura'])
                            ? date('d/m/Y \à\s H:i', strtotime($chamado['data_abertura']))
                            : '';
                    ?>

                    <div class="chamado <?= htmlspecialchars($classeCard) ?>">
                        <div class="informacoes">
                            <span class="status <?= htmlspecialchars($classeStatus) ?>">
                                <?= htmlspecialchars($chamado['condicao']) ?>
                            </span>

                            <strong>ID DO CHAMADO: <?= htmlspecialchars((string)$chamado['codigo']) ?></strong>
                            <p><?= htmlspecialchars($chamado['titulo']) ?></p>

                            <small>
                                Descrição: <?= htmlspecialchars($chamado['descricao']) ?>
                            </small>

                            <?php if ($dataFormatada !== ''): ?>
                                <small class="data">
                                    ▢ <?= htmlspecialchars($dataFormatada) ?>
                                </small>
                            <?php endif; ?>
                        </div>

                        <div class="responsavel">
                            <?php if (!empty($chamado['tecnico_nome'])): ?>
                                <span>
                                    <?= $classeCard === 'resolvido' ? 'Atendido por:' : 'Está sendo Atendido por:' ?>
                                    <?= htmlspecialchars($chamado['tecnico_nome']) ?>
                                </span>
                                <button type="button">Chat</button>
                            <?php else: ?>
                                <button type="button">Ver</button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <!--PAGINAÇÃO-->
            <div class="paginacao">
                <a href="Chamados.php?pagina=1" <?= $paginaAtual === 1 ? 'class="ativo"' : '' ?>>1</a>
                <a href="Chamados.php?pagina=2" <?= $paginaAtual === 2 ? 'class="ativo"' : '' ?>>2</a>
            </div>
        </section>


        <!--PAINEL DE FUNCIONÁRIOS-->
        <aside class="painel-funcionarios">
            <h2>
                Funcionários<br>
                disponíveis
            </h2>


            <!-- FUNCIONÁRIO 1 -->
            <div class="funcionario disponivel">
                <strong>Alana Maria Pereira Dahora</strong>
                <span>Disponível</span>
            </div>


            <!--FUNCIONÁRIO 2-->
            <div class="funcionario atendimento">
                <strong>Allan Sobral</strong>
                <span>Em atendimento</span>
            </div>


            <!--FUNCIONÁRIO 3-->
            <div class="funcionario atendimento">
                <strong>Gabriel Macedo</strong>
                <span>Em atendimento</span>
            </div>


            <!-- FUNCIONÁRIO 4 -->
            <div class="funcionario disponivel">
                <strong>Lucas Gonçalves</strong>
                <span>Disponível</span>
            </div>
        </aside>
    </main>


    <!--RODAPÉ-->
    <footer></footer>

</body>
</html>