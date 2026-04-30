<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Jogos</title>
<link rel="stylesheet" href="jogos.css">
</head>
<body>

<nav class="menu">
  <ul>
    <li><a href="index.html" class="active">Início</a></li>
    <li><a href="index.php#sobre">Sobre</a></li>
    <li><a href="index.php#modalidades">Modalidades</a></li>
    <li><a href="jogos.php">Cadastrar Jogos</a></li>
    <li><a href="classificacao.php">Classificação</a></li>
  </ul>
</nav>

<section class="card">
<h1>Cadastrar Jogo</h1>

<?php
$mensagem = "";

// VERIFICA SE ENVIOU O FORMULÁRIO
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        empty($_POST['t1']) ||
        empty($_POST['t2']) ||
        empty($_POST['modalidade']) ||
        empty($_POST['vencedor'])
    ) {
        $mensagem = "Preencha todos os campos!";
    } else {

        $t1 = $_POST['t1'];
        $t2 = $_POST['t2'];
        $modalidade = $_POST['modalidade'];
        $vencedor = $_POST['vencedor'];

        if ($t1 == $t2) {
            $mensagem = "As turmas devem ser diferentes!";
        } else {

            $ganhador = ($vencedor == "1") ? $t1 : $t2;

            $linha = "$t1|$t2|$modalidade|$ganhador\n";

            $arquivo = fopen("jogos.txt", "a");
            fwrite($arquivo, $linha);
            fclose($arquivo);

            $mensagem = "Jogo cadastrado com sucesso!";
        }
    }
}

// MOSTRA MENSAGEM
if ($mensagem != "") {
    echo "<p style='color:green; font-weight:bold;'>$mensagem</p>";
}
?>

<form method="post">

  <label>Turma 1:</label>
  <select name="t1">
    <option value="">Selecione</option>
    <option>9º ANO</option>
    <option>1º EM</option>
    <option>2º EM</option>
    <option>3º EM</option>
  </select>

  <label>Turma 2:</label>
  <select name="t2">
    <option value="">Selecione</option>
    <option>9º ANO</option>
    <option>1º EM</option>
    <option>2º EM</option>
    <option>3º EM</option>
  </select>

  <label>Modalidade:</label>
  <select name="modalidade">
    <option value="">Selecione</option>
    <option>Voleibol</option>
    <option>Pebolim</option>
    <option>Cabo de Guerra</option>
    <option>Penalidades</option>
    <option>Tênis de Mesa</option>
    <option>Embaixadinha</option>
    <option>Campo Minado</option>
    <option>Lance Livre</option>
    <option>Queimada</option>
  </select>

  <label>Vencedor:</label>
  <select name="vencedor">
    <option value="">Selecione</option>
    <option value="1">Turma 1</option>
    <option value="2">Turma 2</option>
  </select>

  <button type="submit">Salvar Jogo</button>

</form>

<br>
<a href="classificacao.php">Ver Classificação</a>

</section>

</body>
</html>