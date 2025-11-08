Para iniciar os testes é necessário entrar na pasta de onde o projejto foi baixado e executar o comando 

-docker-compose up -d

após a criação dos containers acessar acessar o docker com o comando 

-docker ps (para listar os containers e selecionar o id do container com o MYSQL)

docker exec -it nome_do_container_mysql mysql -u root -p (para acessar o docker específico utilizando a senha "root")

e criar primeiro o banco de dados com o comando

CREATE DATABASE estudophp;
USE estudophp;

e criar a tabela com o comando 

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);


