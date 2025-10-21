CREATE DATABASE agendadecontatos;
USE agendadecontatos;

CREATE TABLE contatos (
    id INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefone VARCHAR(11) NOT NULL,
    nascimento DATE NOT NULL,
    categoria INT NOT NULL,
    FOREIGN KEY (categoria) REFERENCES categorias(id)
);


# categoria recebe valores como 'familia', 'amigos', 'trabalho' e 'fornecedores'

create table categorias (
    id INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
    nome VARCHAR(50) NOT NULL
);

insert into categorias (nome) values ('familia');
insert into categorias (nome) values ('amigos');
insert into categorias (nome) values ('trabalho');
insert into categorias (nome) values ('fornecedores');

ALTER TABLE contatos ADD COLUMN data_cadastro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;