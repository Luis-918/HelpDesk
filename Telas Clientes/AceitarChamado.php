<?php
    namespace HelpDesk\Projeto\TelasClientes;

    use HelpDesk\Projeto\DAO\Conexao;
    use HelpDesk\Projeto\DAO\Atualizar;
    use HelpDesk\Projeto\DAO\Excluir;

    session_start();

    if (!isset($_SESSION['tecnico_codigo'])){
        header("Location: ../index.php");
        exit;
    }//fim do if

    require_once __DIR__ . '/../DAO/Conexao.php';
    require_once __DIR__ . '/../DAO/Atualizar.php';
    require_once __DIR__ . '/../DAO/Excluir.php';

    $conexao = new Conexao();
    $atualizar = new Atualizar();
    $excluir = new Excluir();

    $mensagem = "";

    $tecnicoCodigo = (int) $_SESSION['tecnico_codigo'];
    $nome_funcionario = $_SESSION['nome_tecnico'] ?? 'Técnico';

    $conn = $conexao->conectar();

    if ($_SERVER["REQUEST_METHOD"] === "POST"){

        $codigo = filter_input(INPUT_POST, "id_chamado", FILTER_VALIDATE_INT);
        $acao = $_POST["acao"] ?? "";

        if (!$codigo || !$conn){
            $mensagem = !$codigo
                ? "Selecione um chamado válido."
                : "Erro ao conectar com o banco de dados.";

        }elseif ($acao === "aceitar"){
            $solucao = trim($_POST["solucao"] ?? "");
            $observacoes = trim($_POST["observacoes"] ?? "");

            if ($tecnicoCodigo <= 0){
                $mensagem = "Técnico não autenticado.";

            }elseif ($solucao === ""){
                $mensagem = "Informe a solução do chamado.";

            }else{

                $mensagem = $atualizar->atualizarRelatorioChamado(
                    $conexao,
                    $codigo,
                    $tecnicoCodigo,
                    $solucao,
                    $observacoes
                );
            }//fim do if

        }elseif ($acao === "recusar") {

            $sql = "UPDATE chamado
                    SET condicao = 'Recusado'
                    WHERE codigo = ?
                    AND condicao = 'aguardando atendimento'";

            $stmt = mysqli_prepare($conn, $sql);

            if ($stmt) {

                mysqli_stmt_bind_param($stmt, "i", $codigo);

                if (mysqli_stmt_execute($stmt)) {

                    $mensagem = mysqli_stmt_affected_rows($stmt) > 0
                        ? "Chamado recusado com sucesso!"
                        : "Chamado não encontrado ou não está pendente.";
                }else{
                    $mensagem = "Erro ao recusar chamado.";
                }//fim do if

                mysqli_stmt_close($stmt);

            }else{
                $mensagem = "Erro ao preparar consulta.";
            }//fim do if

        }elseif($acao === "excluir"){
            $mensagem = $excluir->excluirChamado(
                $conexao,
                $codigo
            );

        }else{
            $mensagem = "Ação inválida.";
        }//fim do if
    }//fim do if

    $chamadosPendentes = [];

    if ($conn){

        $sql = "SELECT codigo, titulo, descricao, condicao, data_abertura
                FROM chamado
                WHERE condicao = 'aguardando atendimento'
                ORDER BY data_abertura ASC";

        $resultado = mysqli_query($conn, $sql);

        if ($resultado){
            while ($chamado = mysqli_fetch_assoc($resultado)) {
                $chamadosPendentes[] = $chamado;
            }//fim do while
        }//fim do if
    }//fim do if
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LM Solutions - Aceitar Chamado</title>
    <link rel="stylesheet" href="../assets/css/aceitar.css?v=2">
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

        <!--PAINEL ACEITAR CHAMADO-->
        <section class="painel-aceitar">

            <div class="titulo-painel">

                <div class="icone">▣</div>

                <div>
                    <h1>Aceitar Chamado</h1>
                    <p>Descreva o Relatório do chamado com a solução proposta</p>
                </div>
            </div>

            <hr>


            <!--FORMULÁRIO-->
            <form method="POST" action="">

                <!--ID DO CHAMADO-->
                <div class="campo">
                    <label for="id-chamado">ID DO CHAMADO</label>

                    <select id="id-chamado" name="id_chamado" required>
                        <option value="">Selecione um chamado</option>

                        <?php
                        $conn = $conexao->conectar();

                        $sql = "SELECT codigo, titulo
                                FROM chamado
                                WHERE condicao = 'aguardando atendimento'
                                ORDER BY data_abertura ASC";

                        $resultado = mysqli_query($conn, $sql);

                        while ($chamado = mysqli_fetch_assoc($resultado)){
                        ?>
                            <option value="<?= $chamado['codigo'] ?>">
                                ID: <?= $chamado['codigo'] ?> -
                                <?= htmlspecialchars($chamado['titulo']) ?>
                            </option>
                        <?php
                        }//fim do while
                        ?>
                    </select>
                </div>


                <!--CATEGORIA-->
                <div class="campo">

                    <label for="categoria">Categoria</label>

                    <input
                        type="text"
                        id="categoria"
                        value="Acesso ao sistema">
                </div>


                <!--DESCRIÇÃO-->
                <div class="campo campo-descricao">

                    <textarea 
                        placeholder="Não consigo acessar o sistema"
                    ></textarea>
                </div>

                <div class="campo">
                    <label for="solucao">RELATÓRIO / SOLUÇÃO</label>

                    <textarea
                        id="solucao"
                        name="solucao"
                        placeholder="Descreva a solução aplicada..."
                        required
                    ></textarea>
                </div>

                <div class="campo">
                    <label for="observacoes">OBSERVAÇÕES</label>

                    <textarea
                        id="observacoes"
                        name="observacoes"
                        placeholder="Observações adicionais..."
                    ></textarea>
                </div>


                <!--BOTÕES-->
                <div class="botoes">
                    <button
                        type="submit"
                        name="acao"
                        value="recusar"
                        class="btn-recusar"
                        formnovalidate
                        onclick="return confirm('Deseja realmente recusar este chamado?')"
                    >
                        ⊗ &nbsp; Recusar chamado
                    </button>

                    <button
                        type="submit"
                        name="acao"
                        value="aceitar"
                        class="btn-aceitar"
                    >
                        ➤ &nbsp; Aceitar chamado
                    </button>

                    <button
                        class="btn-excluir"
                        type="submit"
                        name="acao"
                        value="excluir"
                        formnovalidate
                        onclick="return confirm('Deseja realmente excluir este chamado?')"
                    >
                        🗑 Excluir chamado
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


            <!--CHAMADO 1-->
            <div class="chamado-pendente">

                <div class="informacoes">

                    <span class="status">
                        Aguardando<br>Atendimento
                    </span>

                    <strong>Acesso ao sistema</strong>

                    <small>
                        Descrição: Não consigo acessar o sistema
                    </small>

                    <small class="data">
                        ▢ 04/12/2026 às 8:00
                    </small>
                </div>
                <button type="button" class="btn-ver">Ver</button>
            </div>


            <!--CHAMADO 2-->
            <div class="chamado-pendente">

                <div class="informacoes">

                    <span class="status">
                        Aguardando<br>Atendimento
                    </span>

                    <strong>Erro no computador</strong>

                    <small>
                        Descrição: O computador não liga
                    </small>

                    <small class="data">
                        ▢ 30/11/2026 às 14:30
                    </small>

                </div>
                <button type="button" class="btn-ver">Ver</button>
            </div>
        </aside>
    </main>


    <!-- RODAPÉ -->
    <footer></footer>

</body>
</html>