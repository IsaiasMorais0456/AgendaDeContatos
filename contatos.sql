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


#categoria recebe valores como 'familia', 'amigos', 'trabalho' e 'fornecedores'

create table categorias (
    id INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
    nome VARCHAR(50) NOT NULL
);

insert into categorias (nome) values ('familia');
insert into categorias (nome) values ('amigos');
insert into categorias (nome) values ('trabalho');
insert into categorias (nome) values ('fornecedores');

ALTER TABLE contatos ADD COLUMN data_cadastro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;



INSERT INTO contatos (nome, email, telefone, nascimento, categoria) VALUES
('João Silva', 'joao.silva50@example.com', '11987654350', '1990-04-15', 2),
('Mariana Costa', 'mariana.costa50@example.com', '21981234550', '1995-09-02', 1),
('Lucas Pereira', 'lucas.pereira50@example.com', '31999887750', '2000-01-20', 3),
('Ana Oliveira', 'ana.oliveira50@example.com', '11991234550', '1992-07-30', 1),
('Pedro Souza', 'pedro.souza50@example.com', '21992345650', '1988-11-12', 2),
('Carla Mendes', 'carla.mendes50@example.com', '31993456750', '1993-05-05', 4),
('Rafael Gomes', 'rafael.gomes50@example.com', '41994567850', '1990-03-21', 3),
('Beatriz Lima', 'beatriz.lima50@example.com', '11995678950', '1997-12-09', 2),
('Gabriel Rocha', 'gabriel.rocha50@example.com', '21996789050', '1985-02-28', 3),
('Fernanda Alves', 'fernanda.alves50@example.com', '31997890150', '1991-06-17', 1),
('Mateus Araujo', 'mateus.araujo50@example.com', '11998901250', '1994-08-08', 3),
('Juliana Martins', 'juliana.martins50@example.com', '21999012350', '1989-10-25', 1),
('Thiago Ribeiro', 'thiago.ribeiro50@example.com', '31990123450', '1996-03-02', 2),
('Larissa Nunes', 'larissa.nunes50@example.com', '41991234550', '1998-05-14', 4),
('André Barros', 'andre.barros50@example.com', '11992345651', '1987-01-30', 3),
('Paula Fernandes', 'paula.fernandes50@example.com', '21993456751', '1992-09-09', 1),
('Diego Castro', 'diego.castro50@example.com', '31994567851', '1993-11-11', 2),
('Aline Santana', 'aline.santana50@example.com', '41995678951', '1991-12-19', 1),
('Vitor Melo', 'vitor.melo50@example.com', '11996789051', '1986-07-07', 3),
('Sofia Ramos', 'sofia.ramos50@example.com', '21997890151', '1999-02-02', 2),
('Henrique Pinto', 'henrique.pinto50@example.com', '31998901251', '1984-04-04', 4),
('Bruna Dias', 'bruna.dias50@example.com', '41999012351', '1990-06-06', 1),
('Eduardo Teixeira', 'eduardo.teixeira50@example.com', '11990123451', '1995-08-18', 3),
('Marisa Cardoso', 'marisa.cardoso50@example.com', '21991234551', '1983-03-27', 2),
('Rogério Lima', 'rogerio.lima50@example.com', '31992345652', '1978-09-21', 4),
('Camila Cruz', 'camila.cruz50@example.com', '41993456752', '1997-01-05', 1),
('Fábio Vieira', 'fabio.vieira50@example.com', '11994567852', '1992-02-14', 3),
('Natália Sousa', 'natalia.sousa50@example.com', '21995678952', '1994-10-30', 2),
('Gustavo Campos', 'gustavo.campos50@example.com', '31996789052', '1989-12-12', 3),
('Priscila Moreira', 'priscila.moreira50@example.com', '41997890152', '1996-05-21', 1),
('Murilo Rocha', 'murilo.rocha50@example.com', '11998901252', '1991-11-03', 2),
('Renata Pinto', 'renata.pinto50@example.com', '21999012352', '1985-08-29', 1),
('Igor Lopes', 'igor.lopes50@example.com', '31990123452', '1998-07-16', 3),
('Aline Barbosa', 'aline.barbosa50@example.com', '41991234552', '1993-09-12', 2),
('Samuel Freitas', 'samuel.freitas50@example.com', '11992345653', '1982-01-09', 4),
('Tatiane Rocha', 'tatiane.rocha50@example.com', '21993456753', '1990-03-13', 1),
('Leandro Nascimento', 'leandro.nascimento50@example.com', '31994567853', '1987-06-22', 3),
('Débora Almeida', 'debora.almeida50@example.com', '41995678953', '1995-02-17', 2),
('Rafael Cardoso', 'rafael.cardoso51@example.com', '11996789053', '1994-04-24', 3),
('Vanessa Gomes', 'vanessa.gomes50@example.com', '21997890153', '1988-10-10', 1),
('Cauã Mendes', 'caua.mendes50@example.com', '31998901253', '1999-09-09', 3),
('Beatriz Rocha', 'beatriz.rocha51@example.com', '41999012353', '1996-01-01', 2),
('Rodrigo Martins', 'rodrigo.martins50@example.com', '11990123453', '1981-07-07', 4),
('Lívia Azevedo', 'livia.azevedo50@example.com', '21991234553', '1992-11-11', 1),
('César Oliveira', 'cesar.oliveira50@example.com', '31992345654', '1986-02-02', 3),
('Elisa Rocha', 'elisa.rocha50@example.com', '41993456754', '1997-03-03', 2),
('Marcelo Pinto', 'marcelo.pinto50@example.com', '11994567854', '1989-05-05', 3),
('Raquel Silva', 'raquel.silva50@example.com', '21995678954', '1990-08-08', 1),
('Alexandre Souza', 'alexandre.souza50@example.com', '31996789054', '1984-12-12', 4),
('Marta Ribeiro', 'marta.ribeiro50@example.com', '41997890154', '1993-06-06', 2);