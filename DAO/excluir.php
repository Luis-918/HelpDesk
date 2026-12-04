<?php
    namespace HelpDesk\Projeto\DAO;

    use HelpDesk\Projeto\DAO\Conexao;

    class Excluir{

        function excluirCliente(Conexao $conexao, int $codigo){
            try{
                $conn = $conexao->conectarCliente();

                $sql = "DELETE FROM cliente WHERE codigo = ?";
                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param($stmt, "i", $codigo);

                if(mysqli_stmt_execute($stmt)){
                    return mysqli_stmt_affected_rows($stmt) > 0
                        ? "Excluído com sucesso!"
                        : "Cliente não encontrado.";
                }//fim do if

                return "Não foi possível excluir.";

            }catch(\Exception $erro){
                return "Algo deu errado: " . $erro->getMessage();
            }
        }//fim do excluirCliente

        function excluirChamado(Conexao $conexao, int $codigo){
            try{
                $conn = $conexao->conectar();

                $sql = "DELETE FROM chamado WHERE codigo = ?";
                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param($stmt, "i", $codigo);

                if (mysqli_stmt_execute($stmt)){
                    return mysqli_stmt_affected_rows($stmt) > 0
                        ? "Chamado excluído com sucesso!"
                        : "Chamado não encontrado.";
                }

                return "Não foi possível excluir o chamado.";

            }catch(\Exception $erro){
                return "Algo deu errado: " . $erro->getMessage();
            }
        }//fim do excluirChamado

    }//fim da classe
?>
