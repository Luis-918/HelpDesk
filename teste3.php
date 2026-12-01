<?php
//teste3.php
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LM Solutions - Relatório de Chamado</title>
    <link rel="stylesheet" href="assets/css/relatorio.css">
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

        <div class="usuario">👤 Olá, Administrador ⌄</div>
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

            <!--FORMULÁRIO DO RELATÓRIO-->
            <form>

                <!--ID DO CHAMADO-->
                <div class="campo">
                    <label for="id-chamado">ID DO CHAMADO</label>

                    <select id="id-chamado" name="id-chamado">
                        <option value="">Digite o ID do chamado...</option>
                        <option value="113001">113001</option>
                        <option value="113003">113003</option>
                    </select>
                </div>


                <!--SOLUÇÃO DO CHAMADO-->
                <div class="campo">
                    <label for="solucao">Solução do chamado</label>

                    <textarea
                        id="solucao"
                        name="solucao"
                        placeholder="Explique como o problema foi solucionado..."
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
                    <button type="button">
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
                        ▢ 30/11/2026 às 8:00
                    </small>
                </div>

                <div class="identificacao">
                    <strong>
                        ID DO<br>
                        CHAMADO:<br>
                        113001
                    </strong>

                    <button type="button">Ver</button>
                </div>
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

                <div class="identificacao">
                    <strong>
                        ID DO<br>
                        CHAMADO:<br>
                        113003
                    </strong>

                    <button type="button">Ver</button>
                </div>
            </div>
        </aside>
    </main>

    <!--RODAPÉ-->
    <footer></footer>
</body>
</html>