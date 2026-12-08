<?php
    namespace HelpDesk\Projeto\TelasClientes;

    session_start();

    require_once __DIR__ . '/../DAO/conexao.php';
    require_once __DIR__ . '/../DAO/atualizar.php';

    use HelpDesk\Projeto\DAO\Conexao;
    use HelpDesk\Projeto\DAO\Atualizar;

    if (!isset($_SESSION['tecnico_codigo'])) {
        header("Location: ../index.php");
        exit;
    }//fim do if

    $conexao = new Conexao();
    $atualizar = new Atualizar();

    $mensagem = "";

    $tecnicoCodigo = (int) $_SESSION['tecnico_codigo'];
    $nome_funcionario = $_SESSION['nome_tecnico'] ?? 'Técnico';

    $conn = $conexao->conectar();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $conn){

        $idChamado = (int)($_POST['id-chamado'] ?? 0);
        $solucao = trim($_POST['solucao'] ?? '');
        $observacoes = trim($_POST['observacoes'] ?? '');

        if ($idChamado > 0 && $solucao !== ""){

            $mensagem = $atualizar->atualizarRelatorioChamado(
                $conexao,
                $idChamado,
                $tecnicoCodigo,
                $solucao,
                $observacoes
            );

        }else{
            $mensagem = "Selecione um chamado e preencha a solução.";
        }//fim do if
    }//fim do if

    $listaChamados = [];
    $chamadosPendentes = [];

    if ($conn){

        $resTodos = mysqli_query(
            $conn,
            "SELECT codigo, titulo, descricao, condicao, data_abertura
            FROM chamado
            ORDER BY codigo DESC"
        );

        if ($resTodos){
            while ($linha = mysqli_fetch_assoc($resTodos)) {
                $listaChamados[] = $linha;
            }//fim do while
        }//fim do if

        $resPendentes = mysqli_query(
            $conn,
            "SELECT codigo, titulo, descricao, condicao, data_abertura
            FROM chamado
            WHERE condicao <> 'Resolvido'
            ORDER BY codigo DESC"
        );

        if ($resPendentes){
            while ($linha = mysqli_fetch_assoc($resPendentes)){
                $chamadosPendentes[] = $linha;
            }//fim do while
        }//fim do if
    }//fim do if
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LM Solutions - Relatório de Chamado</title>
    <link rel="stylesheet" href="../assets/css/relatorio.css">
</head>
<body>

    <!--CABEÇALHO-->
    <header class="topo">
        <div class="logo">
            <strong>LM</strong> | <span>LM SOLUTIONS</span>
        </div>

        <nav>
            <a href="teste1.php">⌂ INÍCIO</a>
            <a href="teste2.php" class="ativo">▣ CHAMADOS</a>
            <a href="sobre.php">ⓘ SOBRE</a>
        </nav>

        <div class="usuario">
            👤 Olá, <?= htmlspecialchars($nome_funcionario)?>

            <a href="../logout.php">Sair</a>
        </div>
    </header>


    <!--CONTEÚDO PRINCIPAL-->
    <main class="conteudo">

        <!--PAINEL DE RELATÓRIO-->
        <section class="painel-relatorio">

            <!--TÍTULO DO RELATÓRIO-->
            <div class="titulo-painel">
                <div class="icone">▣</div>

                <div>
                    <h1>Relatório de Chamado</h1>
                    <p>Descreva o Relatório do chamado com a solução proposta</p>
                </div>
            </div>

            <hr>

            <?php if ($mensagem !== ""): ?>
                <p class="aviso"><?= htmlspecialchars($mensagem) ?></p>
            <?php endif; ?>

            <!--FORMULÁRIO DO RELATÓRIO-->
            <form action="" method="POST">

                <!--ID DO CHAMADO-->
                <div class="campo">
                    <label for="id-chamado">ID DO CHAMADO</label>

                    <select id="id-chamado" name="id-chamado" required>
                        <option value="">Selecione o ID do chamado...</option>
                        <?php foreach ($listaChamados as $item): ?>
                            <option value="<?= htmlspecialchars((string)$item['codigo']) ?>">
                                <?= htmlspecialchars((string)$item['codigo']) ?> - <?= htmlspecialchars($item['titulo']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>


                <!--SOLUÇÃO DO CHAMADO-->
                <div class="campo">
                    <label for="solucao">Solução do chamado</label>

                    <textarea
                        id="solucao"
                        name="solucao"
                        placeholder="Explique como o problema foi solucionado..."
                        required
                    ></textarea>
                </div>


                <!--OBSERVAÇÕES-->
                <div class="campo">
                    <label for="observacoes">
                        Observações <span>(opcional)</span>
                    </label>

                    <input
                        type="text"
                        id="observacoes"
                        name="observacoes"
                        placeholder="Digite observações referentes ao problema ou a solução...">
                </div>


                <!--BOTÃO FINALIZAR-->
                <div class="botao-finalizar">
                    <button type="submit">
                        ➤ &nbsp; Finalizar Chamado
                    </button>
                </div>
            </form>
        </section>


        <!--PAINEL DE CHAMADOS PENDENTES-->
        <aside class="painel-pendentes">

            <h2>
                Chamados<br>
                Pendentes
            </h2>

            <?php if (empty($chamadosPendentes)): ?>
                <p>Nenhum chamado pendente.</p>
            <?php else: ?>
                <?php foreach ($chamadosPendentes as $pendente): ?>
                    <?php
                        $dataFormatada = !empty($pendente['data_abertura'])
                            ? date('d/m/Y \à\s H:i', strtotime($pendente['data_abertura']))
                            : '';
                    ?>
                    <div class="chamado-pendente">
                        <div class="informacoes">
                            <span class="status">
                                <?= htmlspecialchars($pendente['condicao']) ?>
                            </span>

                            <strong><?= htmlspecialchars($pendente['titulo']) ?></strong>

                            <small>
                                Descrição: <?= htmlspecialchars($pendente['descricao']) ?>
                            </small>

                            <?php if ($dataFormatada !== ''): ?>
                                <small class="data">
                                    ▢ <?= htmlspecialchars($dataFormatada) ?>
                                </small>
                            <?php endif; ?>
                        </div>

                        <div class="identificacao">
                            <strong>
                                ID DO<br>
                                CHAMADO:<br>
                                <?= htmlspecialchars((string)$pendente['codigo']) ?>
                            </strong>

                            <button type="button">Ver</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </aside>
    </main>

    <!--RODAPÉ-->
    <footer></footer>
</body>
</html>