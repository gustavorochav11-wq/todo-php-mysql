<?php
//##### CONEXAO COM O BD #####
//configurando o banco,definindo as variaveis com seus valores
$host = "localhost"; 
$banco = "gerenciador_tarefas";
$usuario = "root";
$senha = "";

//aqui fiz o tratamento de erros,decidi fazer a conexao com PDO porque ele atende mais de 10 bancos e queria deixar de uma forma mais acessivel
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION] //estamos dizendo aqui que em casso de erro quero q o php reporte isso em forma de uma exeção
    );
} catch (PDOException $e){  //se der problema na execucao a gnt usa o catch pra pegar o erro e mostrar na tela
    die("Erro na conexão: ". $e->getMessage());
}
