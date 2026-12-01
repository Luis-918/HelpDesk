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

            <!--CHAMADO 1-->
            <div class="chamado resolvido">
                <div class="informacoes">
                    
                    <span class="status concluido">
                        Resolvido
                    </span>
                    
                    <strong>ID DO CHAMADO: 113004</strong>
                    <p>Problema no Wi-Fi</p>

                    <small>
                        Descrição: Não consigo conectar no Wi-Fi
                    </small>

                    <small class="data">
                        ▢ 30/11/2026 às 14:30
                    </small>

                </div>

                <div class="responsavel">
                    <span>Atendido por: Alana</span>
                    <button type="button">Chat</button>
                </div>
            </div>


            <!-- CHAMADO 2 -->
            <div class="chamado andamento">
                <div class="informacoes">
                    <span class="status em-andamento">
                        Em andamento
                    </span>

                    <strong>ID DO CHAMADO: 113002</strong>

                    <p>Erro no Computador</p>

                    <small>
                        Descrição: O computador está muito lento
                    </small>

                    <small class="data">
                        ▢ 30/11/2026 às 09:00
                    </small>
                </div>

                <div class="responsavel">
                    <span>Está sendo Atendido por: Allan</span>
                    <button type="button">Chat</button>
                </div>
            </div>


            <!--CHAMADO 3-->
            <div class="chamado aguardando">
                <div class="informacoes">

                    <span class="status aguardando-status">
                        Aguardando Atendimento
                    </span>

                    <strong>ID DO CHAMADO: 113001</strong>

                    <p>Acesso ao sistema</p>

                    <small>
                        Descrição: Não consigo acessar o sistema
                    </small>

                    <small class="data">
                        ▢ 30/11/2026 às 08:00
                    </small>

                </div>
                <div class="responsavel">
                    <button type="button">Ver</button>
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
