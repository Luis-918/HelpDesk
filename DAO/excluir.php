<?php
    namespace HelpDesk\Projeto\DAO;
    use HelpDesk\Projeto\DAO\Conexao;

    class Excluir{
        function excluirCliente(Conexao $conexao, int $codigo){
            try{
                $conn   = $conexao->conectarCliente();
                $sql    = "delete from cliente where codigo = '$codigo'";
                $result = mysqli_query($conn, $sql);
                if($result){
                    return "<br><br>Excluído com sucesso!";
                } 
                return "<br><br>Não excluído!";
            }catch(Exception $erro){
                return "<br><br>Algo deu errado<br>$erro";
            }
        }//fim do excluir
    }//fim do excluir
?>