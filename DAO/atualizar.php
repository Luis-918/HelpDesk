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
        ){
            try{
                $conn = $conexao->conectar();
                if (!$conn){
                    return "Falha na conexão com o banco.";
                }

                $textoRelatorio = $solucao;
                if ($observacoes !== ""){
                    $textoRelatorio .= " | Obs: " . $observacoes;
                }

                $descricaoEscapada = mysqli_real_escape_string($conn, $textoRelatorio);

                $sql = "UPDATE chamado
                        SET descricao = '$descricaoEscapada',
                            condicao = 'Resolvido',
                            data_fechamento = NOW()
                        WHERE codigo = $codigo";

                $result = mysqli_query($conn, $sql);

                if ($result){
                    return "Chamado atualizado com sucesso!";
                }

                return "Não foi possível atualizar o chamado.";
            } catch (\Exception $erro) {
                return "Algo deu errado: " . $erro->getMessage();
            }
        }

    }//fim da classe
?>
