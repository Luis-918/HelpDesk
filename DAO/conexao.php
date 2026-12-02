<?php
namespace HelpDesk\Projeto\DAO;

class Conexao
{
    public function conectar()
    {
        try{
            $conn = mysqli_connect('localhost', 'root', '', 'helpdesk');
            if (!$conn) {
                throw new \Exception('Falha na conexão: ' . mysqli_connect_error());
            }
            mysqli_set_charset($conn, 'utf8mb4');
            return $conn;
        } catch (\Exception $erro) {
            echo "<br><br>Algo deu errado!<br><br>" . $erro->getMessage();
            return null;
        }
    }
}