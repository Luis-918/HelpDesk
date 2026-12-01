<?php
    namespace HelpDesk\Projeto\DAO;

    use HelpDesk\Projeto\DAO\Conexao;

    class Cadastrar {

        public function cadastrarCliente(Conexao $conexao,
                                          string $nome,
                                          int $CPF,
                                          string $telefone,
                                          string $email,
                                          string $senha,
                                          string $empresa,
                                          string $data_cadastro)
        {

            try {
                $conn = $conexao->conectar();

                $sql = "insert into cliente
                        (nome, CPF_CNPJ, telefone, email, senha, empresa, data_cadastro)
                        values
                        ('$nome', '$CPF', '$telefone', '$email', '$senha', '$empresa', '$data_cadastro')";

                $result = mysqli_query($conn, $sql);

                if ($result){
                    return "<br><br>Cadastrado com sucesso!";
                }

                return "<br><br>Não Cadastrado";

            } catch (\Exception $erro) {
                echo "<br><br>Algo deu errado!<br><br>" . $erro->getMessage();
            }

        }//fim do método cadastrarCliente


        public function cadastrarChamado(Conexao $conexao,
                                         string $descricao,
                                         int $categoria_codigo,
                                         int $cliente_codigo,
                                         string $prioridade = "Média")
        {

            try {

                $conn = $conexao->conectar();

                $titulo = "Novo chamado";
                $condicao = "Aguardando Atendimento";

                $sql = "insert into chamado
                        (titulo, descricao, prioridade, condicao,
                         data_abertura, data_fechamento,
                         cliente_codigo, tecnico_codigo, categoria_codigo)

                        values
                        ('$titulo', '$descricao', '$prioridade', '$condicao',
                         NOW(), NULL, '$cliente_codigo', NULL, '$categoria_codigo')";

                $result = mysqli_query($conn, $sql);

                if ($result){
                    return "<br><br>Chamado cadastrado com sucesso!";
                }

                return "<br><br>Não foi possível cadastrar o chamado.";

            }catch (\Exception $erro){

                echo "<br><br>Algo deu errado!<br><br>" . $erro->getMessage();

            }

        }//fim do método cadastrarChamado

    }//fim da classe Cadastrar
?>