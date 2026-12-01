<?php
//teste2.php
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LM Solutions - Chamados</title>
    <link rel="stylesheet" href="assets/css/chamados.css">
</head>
<body>

    <!--CABEÇALHO-->
    <header class="topo">
        <div class="logo">
            <strong>LM</strong> | <span>LM SOLUTIONS</span>
        </div>

        <nav>
            <a href="teste1.php">⌂ INÍCIO</a>
            <a href="teste2.php" class="ativo">▣ MEUS CHAMADOS</a>
            <a href="sobre.php">ⓘ SOBRE</a>
        </nav>
        <div class="usuario">👤 Olá, Funcionário ⌄</div>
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

            <!--CHAMADO 4-->
            <div class="chamado resolvido">
                <div class="informacoes">
                    
                    <span class="status aguardando-status">
                        Aguardando Atendimento
                    </span>
                    
                    <strong>ID DO CHAMADO: 113003</strong>
                    
                    <p>Erro no Computador</p>

                    <small>
                        Descrição: O computador não está ligando
                    </small>

                    <small class="data">
                        ▢ 30/11/2026 às 14:30
                    </small>

                </div>

                <div class="responsavel">
                    <span>Atendido por: Gabriel</span>
                    <button type="button">Chat</button>
                </div>
            </div>


            <!-- CHAMADO 5 -->
            <div class="chamado andamento">
                <div class="informacoes">
                    <span class="status concluido">
                        Resolvido
                    </span>

                    <strong>ID DO CHAMADO: 112902</strong>

                    <p>Erro na Impressora</p>

                    <small>
                        Descrição: Não está imprimindo
                    </small>

                    <small class="data">
                        ▢ 30/11/2026 às 13:40
                    </small>
                </div>

                <div class="responsavel">
                    <span>Está sendo Atendido por: Lucas</span>
                    <button type="button">Chat</button>
                </div>
            </div>


            <!--CHAMADO 6-->
            <div class="chamado aguardando">
                <div class="informacoes">

                    <span class="status concluido">
                        Resolvido
                    </span>

                    <strong>ID DO CHAMADO: 112901</strong>

                    <p>Erro no Computador</p>

                    <small>
                        Descrição: O maouse não está funcionando
                    </small>

                    <small class="data">
                        ▢ 30/11/2026 às 12:30
                    </small>

                </div>
                <div class="responsavel">
                    <span>Está sendo Atendido por: Lucas</span>
                    <button type="button">Chat</button>
                </div>
            </div>


            <!--PAGINAÇÃO-->
            <div class="paginacao">
                <a href="teste2.php">1</a>
                <a href="teste2.1.php">2</a>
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
