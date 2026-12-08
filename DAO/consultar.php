<?php
    namespace HelpDesk\Projeto\DAO;
    use HelpDesk\Projeto\DAO\Conexao;

    class Consultar{
        function consultarCliente(Conexao $conexao, int $codigo){
            try{
                $conn   = $conexao->conectar();
                $sql    = "select * from cliente where codigo = '$codigo'";
                $result = mysqli_query($conn, $sql);
                //Buscar o dado no banco
                while($dados = mysqli_fetch_Array($result)){
                    if($dados['codigo'] == $codigo){
                        return  "<br>Código: ".$dados['codigo'].
                                "<br>Nome: ".$dados['nome'].
                                "<br>CPF: ".$dados['CPF'].
                                "<br>Telefone: ".$dados['telefone'].
                                "<br>Email: ".$dados['email'].
                                "<br>Senha: ".$dados['senha'].
                                "<br>Empresa: ".$dados['empresa'].
                                "<br>Data de Cadastro: ".$dados['data_cadastro'];
                    }//fim do if
                }//fim do while
            }catch(Exception $erro){
                return "<br><br>Algo deu errado!<br><br>$erro";
            }
        }//fim do consultar


        public function consultarFuncionario(Conexao $conexao, int $codigo){
                try{
                    $conn = $conexao->conectar();
                    $sql = "SELECT * FROM funcionario WHERE codigo = ?";
                    $stmt = mysqli_prepare($conn, $sql);
                    mysqli_stmt_bind_param($stmt, "i", $codigo);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    $dados = mysqli_fetch_assoc($result);
                    mysqli_stmt_close($stmt);

                    if ($dados){

                        return "<br>Código: ".$dados['codigo'].
                            "<br>Nome: ".$dados['nome'].
                            "<br>CPF/CNPJ: ".$dados['CPF_CNPJ'].
                            "<br>Telefone: ".$dados['telefone'].
                            "<br>Email: ".$dados['email'].
                            "<br>Empresa: ".$dados['empresa'].
                            "<br>Data de Cadastro: ".$dados['data_cadastro'];
                    }
                    return "Funcionário não encontrado.";
                }catch (\Exception $erro){
                    return "Algo deu errado: ".$erro->getMessage();
                }
            }

        
        public function listarChamados(
            Conexao $conexao,
            int $limite = 3,
            int $offset = 0,
            int $clienteCodigo = 0
        ){

            $conn = $conexao->conectar();

            $sql = "SELECT
                        chamado.codigo,
                        chamado.titulo,
                        chamado.descricao,
                        chamado.condicao,
                        chamado.data_abertura,
                        tecnico.nome AS tecnico_nome
                    FROM chamado
                    LEFT JOIN tecnico
                        ON chamado.tecnico_codigo = tecnico.codigo
                    WHERE chamado.cliente_codigo = ?
                    ORDER BY chamado.codigo DESC
                    LIMIT ? OFFSET ?";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "iii",
                $clienteCodigo,
                $limite,
                $offset
            );

            mysqli_stmt_execute($stmt);

            $resultado = mysqli_stmt_get_result($stmt);

            $chamados = [];

            while ($linha = mysqli_fetch_assoc($resultado)){
                $chamados[] = $linha;
            }//fim do while

            return $chamados;
        }
    }//fim da classe consultar
?>