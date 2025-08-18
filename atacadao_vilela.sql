create database atacadao_vilela;
use atacadao_vilela;

create table categorias(
id_cat int auto_increment not null primary key,
nome_cat varchar(16) not null
);
create table produtos(
id_prod int auto_increment not null primary key,
nome_prod varchar(32) not null,
TB_preco_produto decimal(10,2) not null
);
alter table produtos
add column id_cat integer not null;
alter table produtos
add constraint pk_categoria_fk_produtos
foreign key (id_cat)
references categorias(id_cat);
insert into categorias(nome_cat) values ('Frigoríficos'); 
insert into categorias(nome_cat) values ('Besteiras'); 
insert into categorias(nome_cat) values ('Salgados');
insert into produtos (nome_prod, id_cat, TB_preco_produto) values 
('Carne de bezerro','1' , '20.00'),
('brigadeiro','2' , '5.00'),
('beijinho', '2', '5.00'),
('carne de avestruz', '1', '6.00'),
('coxinha', '3', '7.00'),
('joelho', '3', '4.00');
alter table produtos
modify column id_prod integer
after nome_prod;
select * from produtos;
alter table produtos
modify column TB_preco_produto decimal(10,2) not null;
use atacadao_vilela;



