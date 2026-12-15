<?php
//##### SALVANDO OS DADOS #####
// conectando com o arquivo do banco
require_once "conexao.php";

$titulo = trim($_POST["titulo"] ?? ""); //guardando o titulo/prioridade em variavies,por padrao,se tiver vazio sem nenhuma informação,deixamos sem nd mesmo
$prioridade = $_POST["prioridade"] ?? "media"; //aqui por padrao se nao tiver nada fica marcado como media mesmo

if($titulo === ""){ //se no titulo tiver vazio,manda o navegador de volta pra pagina e encerra o programa
    header("Location: index.php");
    exit;
}

$sql = "INSERT INTO tarefas (titulo,prioridade) VALUES (:titulo,:prioridade)"; //inserindo comandos do sql numa variavel $sql
$stmt = $pdo->prepare($sql); //Prepara a query no pdo pro banco analisar a estrutura antes dos valores
$stmt->execute([ //executando
     ":titulo" => $titulo, //substituindo os espacos em branco do titulo e prioridade pelos valores reais com seguranca
     ":prioridade"=> $prioridade
]);

header("Location: index.php"); //de volta pra pagina
exit; //fim do programa