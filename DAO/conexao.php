<?php
    namespace HelpDesk\Projeto\DAO;

    class Conexao{
        function conectarCliente(){
            try{
                $conn = mysqli_connect('localhost','root','','clinica');
                if($conn){
                    //echo "Conectado!";
                    return $conn;
                }else{
                    echo "Conexão Falhou!";
                }
            }
            catch(Exception $erro)
            {
                echo "<br><br>Algo deu errado!<br><br>".$erro;
            }
        }//fim do método
    }//fim da classe
?>