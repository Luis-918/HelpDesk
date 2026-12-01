<?php
    namespace HelpDesk\Projeto\DAO;
    use HelpDesk\Projeto\DAO\Conexao;

    class Atualizar{
        function atualizarCliente(Conexao $conexao, 
                                           int $codigo,
                                         string $campo, 
                                      string $novoDado)
        {
            try{
                $conn = $conexao->conectar();
                $sql  = "update cliente set $campo = '$novoDado' where codigo = '$codigo'";
                $result = mysqli_query($conn, $sql);
                if($result){
                    return "<br><br>Dado Atualizado com sucesso!";
                }
                return "<br><br>Não atualizado!";
            }catch(Exception $erro){
                return "<br><br>Algo deu errado <br>$erro";
            }//fim do catch
        }//fim do método de atualização
    }//fim da classe
?>
