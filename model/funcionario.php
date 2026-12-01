<?php
    namespace HelpDesk\Projeto\model;

    class funcionario{
        //Atributo é private = Encapsulamento
        private int $codigo;
        private string $nome;
        private string $CPF_CNPJ;
        private string $telefone;
        private string $email;
        private string $senha;
        private string $empresa;
        private string $data_cadastro;

        public function __construct(){
            $this->codigo        = 0;
            $this->nome          = "";
            $this->CPF_CNPJ      = "";
            $this->telefone      = "";
            $this->email         = "";
            $this->senha         = "";
            $this->empresa       = "";
            $this->data_cadastro = "";
        }//fim do construtor

        public function __get(string $dado):mixed
        {
            return $this->dado;
        }//fim do get

        public function __set(string $variavel, string $novoDado):void
        {
            $this->variavel = $novoDado;
        }//fim do set

        public function imprimir():string
        {
            return "<br>Código: ".$this->codigo.
                   "<br>Nome: ".$this->nome.
                   "<br>CPF_CNPJ: ".$this->CPF_CNPJ.
                   "<br>Telefone: ".$this->telefone.
                   "<br>Email: ".$this->email.
                   "<br>Empresa: ".$this->empresa.
                   "<br>Data de Cadastro: ".$this->data_cadastro;
        }//fim do método imprimir
    }//fim da classe
?>