<?php
//##### CONCLUINDO A TAREFA #####
//conectando com o banco
require_once "conexao.php";

$id = (int) ($_POST["id"] ?? 0); //guardando o id pelo post,convertendo pra inteiro e por padrao marcando como 0 se nada estiver marcado

//so executa se o id for diferente de 0
if($id > 0){
    $sql = "UPDATE tarefas SET concluida = CASE WHEN concluida = 1 THEN 0 ELSE 1 END WHERE id = :id";
    //preparando a query no pdo separando a estrutura sql do parametro :id
    $stmt = $pdo->prepare($sql);
    //fazendo a troca,adicionando o valor real do id. razoes de segurança
    $stmt->execute([":id"=>$id]);
}
//redirecionando e encerrando o codigo
header("Location: index.php");
exit;