<?php
    namespace HelpDesk\Projeto\DAO;

    use HelpDesk\Projeto\DAO\Conexao;

    class Cadastrar{

        public function cadastrarCliente(
            Conexao $conexao,
            string $nome,
            int $CPF,
            string $telefone,
            string $email,
            string $senha,
            string $empresa,
            string $data_cadastro
        ){

            try{

                $conn = $conexao->conectar();

                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

                $sql = "INSERT INTO cliente
                        (nome, CPF_CNPJ, telefone, email, senha, empresa, data_cadastro)
                        VALUES (?, ?, ?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $stmt,
                    "sisssss",
                    $nome,
                    $CPF,
                    $telefone,
                    $email,
                    $senhaHash,
                    $empresa,
                    $data_cadastro
                );

                $result = mysqli_stmt_execute($stmt);

                if ($result){
                    return "<br><br>Cliente cadastrado com sucesso!";
                }//fim do if

                return "<br><br>Não foi possível cadastrar o cliente.";

            }catch(\Exception $erro){

                return "<br><br>Algo deu errado: <br><br>" . $erro->getMessage();

            }
        }//fim do método cadastrarCliente



        public function cadastrarChamado(Conexao $conexao,
                                         string $descricao,
                                         int $categoria_codigo,
                                         int $cliente_codigo,
                                         string $prioridade = "Média")
        {

            try{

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
                }//fim do if

                return "<br><br>Não foi possível cadastrar o chamado.";

            }catch (\Exception $erro){
                echo "<br><br>Algo deu errado!<br><br>" . $erro->getMessage();
            }

        }//fim do método cadastrarChamado

    }//fim da classe Cadastrar
?>