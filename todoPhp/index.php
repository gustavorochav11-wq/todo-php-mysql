<?php
//conectando com o banco,sem precisar ficar escrevendo varias vezes o mesmo codigo,se quebrar,ele para de executar
require_once "conexao.php";

// fazendo uma consulta la no banco buscando todas as tarefas, das mais novas para as mais antigas
$stmt = $pdo->query("SELECT * FROM tarefas ORDER BY id DESC");
//os resultados ficam guardados em um array associativo
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefas</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%231f2937' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='3' y='3' width='18' height='18' rx='4' fill='%23e2e8f0'/%3E%3Cpath d='M8 12l2.5 2.5L16 9'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Courier+Prime:ital,wght@0,400;0,700;1,400;1,700&family=Irish+Grover&family=Orbitron:wght@400..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Redaction+35:ital,wght@0,400;0,700;1,400&family=Source+Code+Pro:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">
</head>
<body>
    <main class="painel">
    <h1>Minhas Tarefas</h1>
    <form action="salvar.php" method="post">
        <input type="text" name="titulo" placeholder="Nova tarefa..." required> <br>
        <div class="linhaOpcoes">
        <label for="prioridade">Prioridade</label>
        <select name="prioridade" id="prioridade">
            <option value="Baixa">Baixa</option>
            <option value="Média" selected>Média</option>
            <option value="Alta">Alta</option>
        </select> 
        <button type="submit" class="btnPrimario">Salvar</button>
        </div>
    </form>

    <ul class="listaTarefasa">
        <?php foreach ($tarefas as $t): ?>
        <!--percorrendo o loop-->
            <li>
                <?php if ((int) $t["concluida"] === 1): ?>
                <!--converte o valor da coluna concluida pra inteiro e verifica se ele e igual a 1 (quando ta marcado como concluida)-->
                    <s><?= htmlspecialchars($t["titulo"], ENT_QUOTES, "UTF-8") ?></s> (Concluída)
                <!--quando ta marcado como concluida,ele mostra o titulo da tarefa riscado e coloca no lado que foi concluida"-->
                <?php else: ?>
                <!--se nao for 1 significa q a tarefa ta pendente-->
                    <?= htmlspecialchars($t["titulo"], ENT_QUOTES, "UTF-8") ?>
                <!--mostra na tela o titulo da tarefa mas sem o risco nem indicando se foi concluida-->
                <?php endif; ?>
                <!--fim da condicional-->
                (<?= htmlspecialchars($t["prioridade"], ENT_QUOTES, "UTF-8") ?>)
                <!--exibindo a prioridade escolhida entre parenteses,mas passando pelo htmlspecialchars pra evitar q algum caractere especial quebre o html ou rode código malicioso na pagina-->
                <form action="concluir.php" method="post" style="display:inline;">
                    <!-- forçando o id a ser inteiro no post para saber qual registro alterar,aproveitei pra estilizar,deixando os dois formularios lado a lado,em vez de quebrar pra baixo -->
                    <input type="hidden" name="id" value="<?= (int) $t["id"] ?>">
                    <!--imprimindo o resultado,se concluida for igual a 1,mostra "desmarcar" la no botao,senao mostra "concluir". usei o ternario pro codigo ficar mais limpo na tela rs-->
                    <button type="submit"><?= (int) $t["concluida"] === 1 ? "Desmarcar" : "Concluir" ?></button>
                </form>

                <form action="excluir.php" method="post" style="display:inline;">
                    <!-- aq e o mesmo esquema,manda só o id da tarefa pro arquivo excluir.php apagar la do banco -->
                    <input type="hidden" name="id" value="<?= (int) $t["id"] ?>">
                    <button type="submit">Excluir</button>
                </form>
            </li>
            <?php endforeach; ?>
    </ul>
    <footer class="rodape">
        Feito por Gustavo M. Rocha
    </footer>
    </main>
</body>
</html>