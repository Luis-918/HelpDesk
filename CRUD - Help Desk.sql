use helpdesk;

show tables;

-- ==========================================
-- TABELA CLIENTE
-- ==========================================
select * from cliente;

-- 1º Inserir - CREATE (5 INSERTS)
insert into cliente(codigo, nome, CPF, telefone, email, senha, empresa, data_cadastro)
values('', 'João Silva', 12345678901, '11999990001', 'joao@empresa.com', '123456', 'Tech ABC', '2025-01-10');

insert into cliente(codigo, nome, CPF, telefone, email, senha, empresa, data_cadastro)
values('', 'Maria Souza', 12345678902, '11999990002', 'maria@empresa.com', '123456', 'Comércio XYZ', '2025-01-11');

insert into cliente(codigo, nome, CPF, telefone, email, senha, empresa, data_cadastro)
values('', 'Carlos Lima', 12345678903, '11999990003', 'carlos@empresa.com', '123456', 'Indústria Beta', '2025-01-12');

insert into cliente(codigo, nome, CPF, telefone, email, senha, empresa, data_cadastro)
values('', 'Ana Costa', 12345678904, '11999990004', 'ana@empresa.com', '123456', 'Logística Sul', '2025-01-13');

insert into cliente(codigo, nome, CPF, telefone, email, senha, empresa, data_cadastro)
values('', 'Pedro Alves', 12345678905, '11999990005', 'pedro@empresa.com', '123456', 'Varejo Norte', '2025-01-14');

-- 2º SELECT - READ (4 SELECTS)
select * from cliente;
select * from cliente where codigo = 1;
select nome, email, empresa from cliente;
select * from cliente order by nome;

-- 3º Atualizar - UPDATE (3 UPDATES)
update cliente set telefone = '11988880001' where codigo = 1;
update cliente set empresa = 'Grupo ABC Brasil' where codigo = 2;
update cliente set email = 'carlos.lima@empresa.com' where codigo = 3;


-- ==========================================
-- TABELA DEPARTAMENTO
-- ==========================================
select * from departamento;

-- 1º Inserir - CREATE (5 INSERTS)
insert into departamento(codigo, nome, descricao)
values('', 'Suporte N1', 'Atendimento inicial e triagem de chamados');

insert into departamento(codigo, nome, descricao)
values('', 'Infraestrutura e Redes', 'Manutenção de servidores, internet e Wi-Fi');

insert into departamento(codigo, nome, descricao)
values('', 'Sistemas e ERP', 'Suporte a softwares internos e banco de dados');

insert into departamento(codigo, nome, descricao)
values('', 'Segurança da Informação', 'Controle de acessos, senhas e firewall');

insert into departamento(codigo, nome, descricao)
values('', 'Hardware e Manutenção', 'Reparo de computadores, impressoras e periféricos');

-- 2º SELECT - READ (4 SELECTS)
select * from departamento;
select * from departamento where codigo = 1;
select nome, descricao from departamento;
select * from departamento order by nome;

-- 3º Atualizar - UPDATE (3 UPDATES)
update departamento set nome = 'Service Desk N1' where codigo = 1;
update departamento set descricao = 'Gestão de redes, servidores e nuvem' where codigo = 2;
update departamento set descricao = 'Suporte avançado a ERP e CRM' where codigo = 3;


-- ==========================================
-- TABELA TÉCNICO
-- ==========================================
select * from tecnico;

-- 1º Inserir - CREATE (5 INSERTS)
insert into tecnico(codigo, nome, CPF, telefone, email, senha, especialidade, departamento_codigo)
values('', 'Lucas Pereira', 98765432101, '11977770001', 'lucas@suporte.com', 'admin123', 'Windows e Office', 1);

insert into tecnico(codigo, nome, CPF, telefone, email, senha, especialidade, departamento_codigo)
values('', 'Fernanda Lima', 98765432102, '11977770002', 'fernanda@suporte.com', 'admin123', 'Redes Cisco e Linux', 2);

insert into tecnico(codigo, nome, CPF, telefone, email, senha, especialidade, departamento_codigo)
values('', 'Marcos Santos', 98765432103, '11977770003', 'marcos@suporte.com', 'admin123', 'SQL e ERP', 3);

insert into tecnico(codigo, nome, CPF, telefone, email, senha, especialidade, departamento_codigo)
values('', 'Juliana Rocha', 98765432104, '11977770004', 'juliana@suporte.com', 'admin123', 'Active Directory e VPN', 4);

insert into tecnico(codigo, nome, CPF, telefone, email, senha, especialidade, departamento_codigo)
values('', 'Rafael Mendes', 98765432105, '11977770005', 'rafael@suporte.com', 'admin123', 'Montagem e Impressoras', 5);

-- 2º SELECT - READ (4 SELECTS)
select * from tecnico;
select * from tecnico where codigo = 1;
select nome, especialidade from tecnico;
select * from tecnico order by departamento_codigo;

-- 3º Atualizar - UPDATE (3 UPDATES)
update tecnico set especialidade = 'Suporte Geral N1' where codigo = 1;
update tecnico set telefone = '11966660002' where codigo = 2;
update tecnico set departamento_codigo = 1 where codigo = 3;


-- ==========================================
-- TABELA CATEGORIA
-- ==========================================
select * from categoria;

-- 1º Inserir - CREATE (5 INSERTS)
insert into categoria(codigo, nome, sla_horas)
values('', 'Acesso e Senhas', 2);

insert into categoria(codigo, nome, sla_horas)
values('', 'Falha de Rede / Internet', 4);

insert into categoria(codigo, nome, sla_horas)
values('', 'Erro no Sistema ERP', 8);

insert into categoria(codigo, nome, sla_horas)
values('', 'Problema em Computador', 24);

insert into categoria(codigo, nome, sla_horas)
values('', 'Solicitação de Equipamento', 48);

-- 2º SELECT - READ (4 SELECTS)
select * from categoria;
select * from categoria where codigo = 1;
select nome, sla_horas from categoria;
select * from categoria order by sla_horas;

-- 3º Atualizar - UPDATE (3 UPDATES)
update categoria set sla_horas = 1 where codigo = 1;
update categoria set nome = 'Queda de Internet / VPN' where codigo = 2;
update categoria set sla_horas = 6 where codigo = 3;


-- ==========================================
-- TABELA CHAMADO
-- ==========================================
select * from chamado;

-- 1º Inserir - CREATE (5 INSERTS)
insert into chamado(codigo, titulo, descricao, prioridade, status, data_abertura, data_fechamento, cliente_codigo, tecnico_codigo, categoria_codigo)
values('', 'Senha bloqueada no sistema', 'Tentei acessar o portal e minha senha bloqueou.', 'Alta', 'Fechado', '2025-06-10 09:00:00', '2025-06-10 09:40:00', 1, 1, 1);

insert into chamado(codigo, titulo, descricao, prioridade, status, data_abertura, data_fechamento, cliente_codigo, tecnico_codigo, categoria_codigo)
values('', 'Sem acesso à internet no setor', 'O Wi-Fi caiu no segundo andar inteiro.', 'Alta', 'Em andamento', '2025-06-11 10:30:00', '', 2, 2, 2);

insert into chamado(codigo, titulo, descricao, prioridade, status, data_abertura, data_fechamento, cliente_codigo, tecnico_codigo, categoria_codigo)
values('', 'Erro ao emitir nota fiscal', 'O sistema ERP retorna erro 500 ao salvar NF.', 'Média', 'Em andamento', '2025-06-12 15:20:00', '', 3, 3, 3);

insert into chamado(codigo, titulo, descricao, prioridade, status, data_abertura, data_fechamento, cliente_codigo, tecnico_codigo, categoria_codigo)
values('', 'Monitor piscando', 'A tela do meu computador fica desligando sozinha.', 'Baixa', 'Aberto', '2025-06-13 11:00:00', '', 4, 4, 4);

insert into chamado(codigo, titulo, descricao, prioridade, status, data_abertura, data_fechamento, cliente_codigo, tecnico_codigo, categoria_codigo)
values('', 'Pedido de mouse sem fio', 'Solicito troca de mouse com defeito.', 'Baixa', 'Aberto', '2025-06-14 16:40:00', '', 1, 1, 5);

-- 2º SELECT - READ (4 SELECTS)
select * from chamado;
select * from chamado where codigo = 1;
select titulo, prioridade, status from chamado;
select * from chamado order by data_abertura desc;

-- 3º Atualizar - UPDATE (3 UPDATES)
update chamado set status = 'Fechado', data_fechamento = '2025-06-11 12:00:00' where codigo = 2;
update chamado set prioridade = 'Alta' where codigo = 3;
update chamado set tecnico_codigo = 2 where codigo = 4;


-- ==========================================
-- TABELA INTERAÇÃO
-- ==========================================
select * from interacao;

-- 1º Inserir - CREATE (5 INSERTS)
insert into interacao(codigo, mensagem, data_envio, autor_tipo, chamado_codigo, cliente_codigo, tecnico_codigo)
values('', 'Bom dia, já resetei sua senha. Pode testar o acesso?', '2025-06-10 09:20:00', 'tecnico', 1, '', 1);

insert into interacao(codigo, mensagem, data_envio, autor_tipo, chamado_codigo, cliente_codigo, tecnico_codigo)
values('', 'Deu certo aqui, muito obrigado!', '2025-06-10 09:35:00', 'cliente', 1, 1, '');

insert into interacao(codigo, mensagem, data_envio, autor_tipo, chamado_codigo, cliente_codigo, tecnico_codigo)
values('', 'Estamos reiniciando o roteador principal do andar.', '2025-06-11 10:45:00', 'tecnico', 2, '', 2);

insert into interacao(codigo, mensagem, data_envio, autor_tipo, chamado_codigo, cliente_codigo, tecnico_codigo)
values('', 'Aguardando retorno da equipe de desenvolvimento sobre o erro 500.', '2025-06-12 16:00:00', 'tecnico', 3, '', 3);

insert into interacao(codigo, mensagem, data_envio, autor_tipo, chamado_codigo, cliente_codigo, tecnico_codigo)
values('', 'Podem verificar ainda hoje? Preciso faturar os pedidos.', '2025-06-12 16:15:00', 'cliente', 3, 3, '');

-- 2º SELECT - READ (4 SELECTS)
select * from interacao;
select * from interacao where chamado_codigo = 1;
select autor_tipo, mensagem, data_envio from interacao;
select * from interacao order by data_envio;

-- 3º Atualizar - UPDATE (3 UPDATES)
update interacao set mensagem = 'Senha resetada com sucesso. Favor testar.' where codigo = 1;
update interacao set mensagem = 'Acesso normalizado, obrigado!' where codigo = 2;
update interacao set data_envio = '2025-06-11 10:50:00' where codigo = 3;


-- ==========================================
-- 4º APAGAR DADOS - DELETE (1 DELETE POR TABELA)
-- ==========================================
delete from interacao where codigo = 5;
delete from chamado where codigo = 5;
delete from categoria where codigo = 5;
delete from tecnico where codigo = 5;
delete from departamento where codigo = 5;
delete from cliente where codigo = 5;
