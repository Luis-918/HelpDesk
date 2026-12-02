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


        public function listarChamados(Conexao $conexao, int $limite = 3, int $offset = 0)
        {
            try{
                $conn = $conexao->conectar();
                if (!$conn){
                    return [];
                }

                $limite = max(1, $limite);
                $offset = max(0, $offset);

                $sql = "SELECT
                            c.codigo,
                            c.titulo,
                            c.descricao,
                            c.condicao,
                            c.data_abertura,
                            t.nome AS tecnico_nome
                        FROM chamado c
                        LEFT JOIN tecnico t ON c.tecnico_codigo = t.codigo
                        ORDER BY c.codigo DESC
                        LIMIT $limite OFFSET $offset";

                $result = mysqli_query($conn, $sql);
                $chamados = [];

                if ($result){
                    while ($dados = mysqli_fetch_assoc($result)){
                        $chamados[] = $dados;
                    }
                }

                return $chamados;
            }catch(\Exception $erro){
                return [];
            }
        }//fim do listar chamados


    }//fim da classe consultar

?>