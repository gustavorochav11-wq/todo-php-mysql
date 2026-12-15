<?php
//##### EXCLUINDO A TAREFA #####
//conectando com o banco
require_once "conexao.php";

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT); //guardando o id e validando se realmente e um numero inteiro

//so apaga se houver um valor inteiro valido de diferente de 0
if ($id && $id > 0) {
    $sql = "DELETE FROM tarefas WHERE id = :id"; //o comando sql para exluir o registro do id correspondente
    $stmt = $pdo->prepare($sql); //preparando a query no pdo separando o comando sql do dado enviado
    $stmt->execute([":id" => $id]); //e enfim,executando,passando o valor real do id no lugar do placeholder :id
}

header("Location: index.php"); //redireciona para a pagina principal e encerra a execução do codigo
exit;