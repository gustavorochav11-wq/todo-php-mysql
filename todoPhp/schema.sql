CREATE DATABASE gerenciador_tarefas;

USE gerenciador_tarefas;

create TABLE tarefas (
     id INT auto_increment primary key,
     titulo varchar(255) not null,
     prioridade varchar(255) default 'media',
     concluida int default 0
);

select*from tarefas;