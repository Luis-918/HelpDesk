create database helpdesk;
 
use helpdesk;

select * from categoria;

insert into categoria (nome, sla_horas)
values ('Hardware', 24), ('Software', 24), ('Internet', 12), ('Rede', 12), ('Outros', 48);

-- Clientes ou solicitantes que abrem os chamados
create table cliente(
    codigo int not null primary key auto_increment,
    nome varchar(200) not null,
    CPF_CNPJ bigint not null,
    telefone varchar(17) not null,
    email varchar(300) not null,
    senha varchar(15) not null,
    empresa varchar(150) not null,
    data_cadastro date not null
)engine = InnoDB;
 
-- Equipes ou setores de suporte (ex: TI, Financeiro, Redes)
create table departamento(
    codigo int not null primary key auto_increment,
    nome varchar(200) not null,
    descricao varchar(300) not null
)engine = InnoDB;
 
-- Técnicos ou atendentes responsáveis por resolver os chamados
create table tecnico(
    codigo int not null primary key auto_increment,
    nome varchar(200) not null,
    CPF bigint not null,
    telefone varchar(17) not null,
    email varchar(300) not null,
    senha varchar(15) not null,
    especialidade varchar(100) not null,
    departamento_codigo int not null
)engine = InnoDB;
 
-- Categorias de problemas (ex: Hardware, Software, Acesso/Senha)
create table categoria(
    codigo int not null primary key auto_increment,
    nome varchar(100) not null,
    sla_horas int not null
)engine = InnoDB;
 
-- Tabela principal dos tickets/chamados
create table chamado(
    codigo int not null primary key auto_increment,
    titulo varchar(100) not null,
    descricao varchar(300) not null,
    prioridade varchar(45) not null,
    condicao varchar(45) not null,
    data_abertura datetime not null,
    data_fechamento datetime not null,
    cliente_codigo int not null,
    tecnico_codigo int not null,
    categoria_codigo int not null
)engine = InnoDB;

-- Histórico de mensagens e respostas dentro de cada chamado
create table interacao(
    codigo int not null primary key auto_increment,
    mensagem varchar(300) not null,
    data_envio datetime not null,
    autor_tipo varchar(45) not null,
    chamado_codigo int not null,
    cliente_codigo int not null,
    tecnico_codigo int not null
)engine = InnoDB;
 
-- Relacionamento Entre Tabelas --
alter table tecnico add constraint tecnicoDepartamento
foreign key(departamento_codigo) references departamento(codigo);
 
alter table chamado add constraint clienteChamado
foreign key(cliente_codigo) references cliente(codigo);
 
alter table chamado add constraint tecnicoChamado
foreign key(tecnico_codigo) references tecnico(codigo);
 
alter table chamado add constraint categoriaChamado
foreign key(categoria_codigo) references categoria(codigo);
 
alter table interacao add constraint interacaoChamado
foreign key(chamado_codigo) references chamado(codigo);
 
alter table interacao add constraint interacaoCliente
foreign key(cliente_codigo) references cliente(codigo);
 
alter table interacao add constraint interacaoTecnico
foreign key(tecnico_codigo) references tecnico(codigo);
