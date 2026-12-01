<?php
//teste4.php
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LM Solutions - Aceitar Chamado</title>
    <link rel="stylesheet" href="assets/css/aceitar.css?v=2">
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
            <form>

                <!--ID DO CHAMADO-->
                <div class="campo">

                    <label for="id-chamado">ID DO CHAMADO</label>

                    <select id="id-chamado" name="id-chamado">
                        <option value="113001">ID DO CHAMADO: 113001</option>
                        <option value="113003">ID DO CHAMADO: 113003</option>
                    </select>
                </div>


                <!--CATEGORIA-->
                <div class="campo">

                    <label for="categoria">Categoria</label>

                    <input
                        type="text"
                        id="categoria"
                        value="Acesso ao sistema"
                        readonly>
                </div>


                <!--DESCRIÇÃO-->
                <div class="campo campo-descricao">

                    <div class="icone-descricao">▰</div>

                    <textarea
                        placeholder="Não consigo acessar o sistema"
                        readonly
                    >Não consigo acessar o sistema</textarea>
                </div>


                <!--BOTÕES-->
                <div class="botoes">

                    <button type="button" class="btn-recusar">
                        ⊗ &nbsp; Recusar chamado
                    </button>

                    <button type="button" class="btn-aceitar">
                        ➤ &nbsp; Aceitar chamado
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