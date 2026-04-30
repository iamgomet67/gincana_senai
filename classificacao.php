<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classificação</title>
    <link rel="stylesheet" href="classificacao.css">
</head>

<body>



    <header>
        <div class="logo"> Circuito SENAI</div>
        <nav>
            <a href="index.html">início</a>
            <a href="index.html#sobre">Sobre</a>

            <a href="index.html#cronograma">Cronograma</a>
            <a href="jogos.php">Cadastrar Jogos</a>
            <a href="classificacao.php">Classificação</a>
        </nav>
    </header>
    <?php

    $pontos = [
        "9º ANO" => 0,
        "1º EM" => 0,
        "2º EM" => 0,
        "3º EM" => 0
    ];

    if (file_exists("jogos.txt")) {

        $arquivo = fopen("jogos.txt", "r");

        while (!feof($arquivo)) {
            $linha = fgets($arquivo);

            if (trim($linha) != "") {
                $dados = explode("|", $linha);

                $ganhador = trim($dados[3]);
                if (isset($pontos[$ganhador])) {
                    $pontos[$ganhador] += 1;
                }
            }
        }

        fclose($arquivo);
    }

    // ORDENA
    arsort($pontos);

    ?>
    <section class="sobre">
        <h2>Classificação das Turmas</h2>

        <table>
            <tr>
                <th>Posição</th>
                <th>Turma</th>
                <th>Pontos</th>
            </tr>

            <?php
            $posicao = 1;

            foreach ($pontos as $turma => $pt) {
                echo "
            <tr>
                <td>{$posicao}º</td>
                <td>{$turma}</td>
                <td>{$pt}</td>
            </tr>";
                $posicao++;
            }
            ?>
        </table>
    </section>
</body>

</html>