create database helpdesk;
 
use helpdesk;

-- Login ADM
create table usuarios(
	codigo int not null primary key auto_increment,
    nome varchar(100) not null,
    email varchar(150) not null,
    senha varchar(255) not null
)engine = InnoDB;

USE helpdesk;

insert into usuarios (codigo, nome, email, senha)
values('', 'adm','adm@exemplo.com','123');

insert into usuarios (codigo, nome, email, senha)
values('', 'luis','luism@exemplo.com','123');

insert into usuarios (codigo, nome, email, senha)
values('', 'paulo','paulo@exemplo.com','123');

insert into usuarios (codigo, nome, email, senha)
values('', 'joão','junin@exemplo.com','123');

-- Clientes ou solicitantes que abrem os chamados
create table cliente(
    codigo int not null primary key auto_increment,
    nome varchar(200) not null,
    CPF_CNPJ bigint not null,
    telefone varchar(17) not null,
    email varchar(300) not null,
    senha varchar(255) not null,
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
    senha varchar(255) not null,
    especialidade varchar(100) not null,
    departamento_codigo int not null
)engine = InnoDB;
 
 create table funcionario(
    codigo int not null primary key auto_increment,
    nome varchar(200) not null,
    CPF_CNPJ bigint not null,
    telefone varchar(17) not null,
    email varchar(300) not null,
    senha varchar(15) not null,
    empresa varchar(150) not null,
    data_cadastro date not null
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
    data_fechamento datetime null,
    relatorio text null,
	observacoes text null,
    cliente_codigo int not null,
    tecnico_codigo int null,
    categoria_codigo int not null
)engine = InnoDB;
 
-- Histórico de mensagens e respostas dentro de cada chamado
create table interacao(
    codigo int not null primary key auto_increment,
    mensagem varchar(300) not null,
    data_envio datetime not null,
    autor_tipo varchar(45) not null,
    chamado_codigo int not null,
    cliente_codigo int null,
    tecnico_codigo int null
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



-- ==========================================
-- CRUD (5 Insert/Create, 4 Select/Read, 3 Update e 1 Delete)
-- ==========================================

use helpdesk;

-- ==========================================
-- TABELA CLIENTE
-- ==========================================
select * from cliente;

-- 1º Inserir - CREATE
-- CREATE (5 INSERTS)
insert into cliente (codigo, nome, cpf_cnpj, telefone, email, senha, empresa, data_cadastro)
values ('', 'joão silva', 12345678901, '11999991111', 'joao@gmail.com', '123456', 'empresa alfa', '2026-01-10');

insert into cliente (codigo, nome, cpf_cnpj, telefone, email, senha, empresa, data_cadastro)
values ('', 'maria santos', 23456789012, '11999992222', 'maria@gmail.com', '123456', 'empresa beta', '2026-01-11');

insert into cliente (codigo, nome, cpf_cnpj, telefone, email, senha, empresa, data_cadastro)
values ('', 'pedro oliveira', 34567890123, '11999993333', 'pedro@gmail.com', '123456', 'empresa gama', '2026-01-12');

insert into cliente (codigo, nome, cpf_cnpj, telefone, email, senha, empresa, data_cadastro)
values ('', 'ana costa', 45678901234, '11999994444', 'ana@gmail.com', '123456', 'empresa delta', '2026-01-13');

insert into cliente (codigo, nome, cpf_cnpj, telefone, email, senha, empresa, data_cadastro)
values ('', 'lucas souza', 56789012345, '11999995555', 'lucas@gmail.com', '123456', 'empresa omega', '2026-01-14');

-- 2º SELECT - READ
-- SELECT (4 SELECTS)
select * from cliente;
select nome, email from cliente;
select * from cliente where codigo = 1;
select * from cliente order by nome asc;

-- 3º Atualizar - UPDATE 
-- UPDATE (3 UPDATES)
update cliente set telefone = '11988881111' where codigo = 1;
update cliente set email = 'maria.santos@gmail.com' where codigo = 2;
update cliente set empresa = 'empresa nova' where codigo = 3;

-- 4º Apagar dados de uma tabela - Delete
-- DELETE (1 DELETE)
delete from cliente where codigo=5;


-- ==========================================
-- TABELA DEPARTAMENTO
-- ==========================================
select * from departamento;

-- 1º Inserir - CREATE
-- CREATE (5 INSERTS)
insert into departamento (codigo, nome, descricao)
values ('', 'ti', 'suporte de tecnologia da informação');

insert into departamento (codigo, nome, descricao)
values ('', 'redes', 'manutenção e gerenciamento de redes');

insert into departamento (codigo, nome, descricao)
values ('', 'financeiro', 'suporte aos sistemas financeiros');

insert into departamento (codigo, nome, descricao)
values ('', 'rh', 'suporte aos sistemas de recursos humanos');

insert into departamento (codigo, nome, descricao)
values ('', 'administrativo', 'suporte administrativo');

-- 2º SELECT - READ
-- SELECT (4 SELECTS)
select * from departamento;
select nome from departamento;
select * from departamento where codigo = 1;
select * from departamento order by nome asc;

-- 3º Atualizar - UPDATE 
-- UPDATE (3 UPDATES)
update departamento set descricao = 'suporte técnico de informática' where codigo = 1;
update departamento set nome = 'infraestrutura de redes' where codigo = 2;
update departamento set descricao = 'gerenciamento financeiro da empresa' where codigo = 3;

-- 4º Apagar dados de uma tabela - Delete
-- DELETE (1 DELETE)
delete from departamento where codigo = 5;


-- ==========================================
-- TABELA TECNICO
-- ==========================================
select * from tecnico;

-- 1º Inserir - CREATE
-- CREATE (5 INSERTS)
insert into tecnico (codigo, nome, cpf, telefone, email, senha, especialidade, departamento_codigo)
values ('', 'carlos mendes', 11122233344, '11977771111', 'carlos@gmail.com', '123456', 'hardware', 1);

insert into tecnico (codigo, nome, cpf, telefone, email, senha, especialidade, departamento_codigo)
values ('', 'fernanda lima', 22233344455, '11977772222', 'fernanda@gmail.com', '123456', 'redes', 2);

insert into tecnico (codigo, nome, cpf, telefone, email, senha, especialidade, departamento_codigo)
values ('', 'ricardo alves', 33344455566, '11977773333', 'ricardo@gmail.com', '123456', 'software', 1);

insert into tecnico (codigo, nome, cpf, telefone, email, senha, especialidade, departamento_codigo)
values ('', 'juliana rocha', 44455566677, '11977774444', 'juliana@gmail.com', '123456', 'sistemas financeiros', 3);

insert into tecnico (codigo, nome, cpf, telefone, email, senha, especialidade, departamento_codigo)
values ('', 'marcos pereira', 55566677788, '11977775555', 'marcos@gmail.com', '123456', 'suporte administrativo', 5);

-- 2º SELECT - READ
-- SELECT (4 SELECTS)
select * from tecnico;
select nome, especialidade from tecnico;
select * from tecnico where codigo = 1;
select
    tecnico.nome,
    tecnico.especialidade,
    departamento.nome as departamento from tecnico inner join departamento on tecnico.departamento_codigo = departamento.codigo;

-- 3º Atualizar - UPDATE 
-- UPDATE (3 UPDATES)
update tecnico set telefone = '11966661111' where codigo = 1;
update tecnico set especialidade = 'manutenção de computadores' where codigo = 2;
update tecnico set departamento_codigo = 2 where codigo = 3;

-- 4º Apagar dados de uma tabela - Delete
-- DELETE (1 DELETE)
delete from tecnico where codigo = 5;


-- ==========================================
-- TABELA FUNCIONARIO
-- ==========================================
select * from funcionario;
 
insert into funcionario(codigo, nome, CPF_CNPJ, telefone, email, senha, empresa, data_cadastro) 
values('', 'rafael', '98765432109','11998765432','rafael@gmail.com', '123','helpdesk', '2026-12-09');



-- ==========================================
-- TABELA CATEGORIA
-- ==========================================
select * from categoria;

-- 1º Inserir - CREATE
-- CREATE (5 INSERTS)
insert into categoria (codigo, nome, sla_horas)
values ('', 'hardware', 24);

insert into categoria (codigo, nome, sla_horas)
values ('', 'software', 24);

insert into categoria (codigo, nome, sla_horas)
values ('', 'internet', 12);

insert into categoria (codigo, nome, sla_horas)
values ('', 'rede', 12);

insert into categoria (codigo, nome, sla_horas)
values ('', 'outros', 48);

-- 2º SELECT - READ
-- SELECT (4 SELECTS)
select * from categoria;
select nome from categoria;
select * from categoria where codigo = 1;
select * from categoria order by sla_horas asc;

-- 3º Atualizar - UPDATE 
-- UPDATE (3 UPDATES)
update categoria set sla_horas = 36 where codigo = 1;
update categoria set nome = 'sistemas' where codigo = 2;
update categoria set sla_horas = 18 where codigo = 3;

-- 4º Apagar dados de uma tabela - Delete
-- DELETE (1 DELETE)
delete from categoria where codigo = 5;


-- ==========================================
-- TABELA CHAMADO
-- ==========================================
select * from chamado;

-- 1º Inserir - CREATE
-- CREATE (5 INSERTS)
insert into chamado (titulo, descricao, prioridade, condicao, data_abertura, data_fechamento, relatorio, observacoes, cliente_codigo, tecnico_codigo, categoria_codigo)
values ('computador não liga', 'computador não apresenta sinal de energia', 'alta', 'em atendimento', '2026-01-15 08:00:00', '2026-01-16 10:00:00', '', '', 1, 6, 1);

insert into chamado (titulo, descricao, prioridade, condicao, data_abertura, data_fechamento, relatorio, observacoes, cliente_codigo, tecnico_codigo, categoria_codigo)
values('computador não liga', 'computador não apresenta sinal de energia', 'alta', 'em atendimento', '2026-01-15 08:00:00', '2026-01-16 10:00:00', '', '', 1, 7, 1);

insert into chamado (titulo, descricao, prioridade, condicao, data_abertura, data_fechamento, relatorio, observacoes, cliente_codigo, tecnico_codigo, categoria_codigo)
values ('erro no sistema', 'sistema apresenta erro ao iniciar', 'media', 'aguardando atendimento', '2026-01-15 09:00:00', '2026-01-17 10:00:00', '', '', 2, 8, 2);

insert into chamado (titulo, descricao, prioridade, condicao, data_abertura, data_fechamento, relatorio, observacoes, cliente_codigo, tecnico_codigo, categoria_codigo)
values ('internet lenta', 'conexão apresenta lentidão', 'alta', 'em atendimento', '2026-01-16 10:00:00', '2026-01-17 12:00:00', '', '', 3, 9, 3);

insert into chamado (titulo, descricao, prioridade, condicao, data_abertura, data_fechamento, relatorio, observacoes, cliente_codigo, tecnico_codigo, categoria_codigo)
values ('problema na rede', 'computador não conecta na rede interna', 'media', 'resolvido', '2026-01-17 11:00:00', '2026-01-18 14:00:00', '', '', 4, 6, 4);

insert into chamado (titulo, descricao, prioridade, condicao, data_abertura, data_fechamento, relatorio, observacoes, cliente_codigo, tecnico_codigo, categoria_codigo)
values ('impressora com defeito', 'impressora não imprime documentos', 'baixa', 'aguardando atendimento', '2026-01-18 13:00:00', '2026-01-19 15:00:00', '', '', 1, 10, 1);

-- 2º SELECT - READ
-- SELECT (4 SELECTS)
select * from chamado;
select titulo, descricao, prioridade from chamado;
select * from chamado where codigo = 1;
select
    chamado.codigo,
    chamado.titulo,
    chamado.prioridade,
    chamado.condicao,
    cliente.nome as cliente,
    tecnico.nome as tecnico,
    categoria.nome as categoria from chamado inner join cliente on chamado.cliente_codigo = cliente.codigo inner join tecnico on chamado.tecnico_codigo = tecnico.codigo inner join categoria on chamado.categoria_codigo = categoria.codigo;

-- 3º Atualizar - UPDATE 
-- UPDATE (3 UPDATES)
update chamado set prioridade = 'alta' where codigo = 1;
update chamado set condicao = 'resolvido' where codigo = 2;
update chamado set descricao = 'impressora não imprime documentos coloridos' where codigo = 3;

-- 4º Apagar dados de uma tabela - Delete
-- DELETE (1 DELETE)
delete from chamado where codigo = 5;


-- ==========================================
-- TABELA INTERACAO
-- ==========================================
select * from interacao;

-- 1º Inserir - CREATE
-- CREATE (5 INSERTS)
insert into interacao (mensagem, data_envio, autor_tipo, chamado_codigo, cliente_codigo, tecnico_codigo)
values ('meu computador não está ligando', '2026-01-15 08:30:00', 'cliente', 6, 1, null);

insert into interacao (mensagem, data_envio, autor_tipo, chamado_codigo, cliente_codigo, tecnico_codigo)
values ('estamos verificando o problema', '2026-01-15 09:00:00', 'tecnico', 7, null, 7);

insert into interacao (mensagem, data_envio, autor_tipo, chamado_codigo, cliente_codigo, tecnico_codigo)
values ('a internet continua lenta', '2026-01-16 11:00:00', 'cliente', 8, 3, null);

insert into interacao (mensagem, data_envio, autor_tipo, chamado_codigo, cliente_codigo, tecnico_codigo)
values ('problema resolvido com sucesso', '2026-01-17 15:00:00', 'tecnico', 9, null, 9);

insert into interacao (mensagem, data_envio, autor_tipo, chamado_codigo, cliente_codigo, tecnico_codigo)
values ('obrigado pelo atendimento', '2026-01-18 16:00:00', 'cliente', 6, 1, null);

-- 2º SELECT - READ
-- SELECT (4 SELECTS)
select * from interacao;
select mensagem, data_envio from interacao;
select * from interacao where codigo = 1;
select
    interacao.codigo,
    interacao.mensagem,
    interacao.data_envio,
    interacao.autor_tipo,
    chamado.titulo,
    cliente.nome as cliente,
    tecnico.nome as tecnico
from interacao inner join chamado on interacao.chamado_codigo = chamado.codigo inner join cliente on interacao.cliente_codigo = cliente.codigo inner join tecnico on interacao.tecnico_codigo = tecnico.codigo;

-- 3º Atualizar - UPDATE 
-- UPDATE (3 UPDATES)
update interacao set mensagem = 'computador voltou a funcionar' where codigo = 1;
update interacao set autor_tipo = 'tecnico' where codigo = 3;
update interacao set mensagem = 'atendimento finalizado' where codigo = 4;

-- 4º Apagar dados de uma tabela - Delete
-- DELETE (1 DELETE)
delete from interacao where codigo = 5;
