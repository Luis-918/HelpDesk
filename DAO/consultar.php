<?php
    namespace HelpDesk\Projeto\DAO;
    use HelpDesk\Projeto\DAO\Conexao;

    class Consultar{
        function consultarCliente(Conexao $conexao, int $codigo){
            try{
                $conn   = $conexao->conectarCliente();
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
    }//fim do consultar

?>