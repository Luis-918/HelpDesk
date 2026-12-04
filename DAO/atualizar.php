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

        
        
        public function atualizarRelatorioChamado(
            Conexao $conexao,
            int $codigo,
            string $solucao,
            string $observacoes = ""
        ) {
            try{
                $conn = $conexao->conectar();

                if (!$conn){
                    return "Falha na conexão com o banco.";
                }//fim do if

                $sql = "UPDATE chamado
                        SET relatorio = ?,
                            observacoes = ?,
                            condicao = 'Resolvido',
                            data_fechamento = NOW()
                        WHERE codigo = ?
                        AND condicao IN ('aguardando atendimento', 'em atendimento')";

                $stmt = mysqli_prepare($conn, $sql);

                if (!$stmt){
                    return "Erro ao preparar consulta: " . mysqli_error($conn);
                }//fim do if

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssi",
                    $solucao,
                    $observacoes,
                    $codigo
                );

                if (mysqli_stmt_execute($stmt)){

                    if(mysqli_stmt_affected_rows($stmt) > 0){
                        return "Chamado atualizado com sucesso!";
                    }//fim do if

                    return "Chamado não encontrado ou já resolvido.";
                }//fim do if

                return "Erro ao atualizar: " . mysqli_stmt_error($stmt);

            } catch(\Throwable $erro){
                return "Algo deu errado: " . $erro->getMessage();
            }
        }//fim do atualizarRelatorioChamado


    }//fim da classe
?>
