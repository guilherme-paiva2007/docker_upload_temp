<?php

$info = [
    "nome" => "Guilherme Ricardo de Paiva",
    "idade" => 18,
    "redes_sociais" => [
        "instagram" => "https://instagram.com/l1nn_l",
        "linkedin" => "https://www.linkedin.com/in/guilherme-paiva-b2a722332/",
        "github" => "https://github.com/guilherme-paiva2007"
    ]
];
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>PHP no Docker</title>
        <link rel="stylesheet" href="./styles/styles.css">
    </head>
    <body>
        <main>
            <div class="container">
                <div class="photo-area">
                    <img src="./imgs/gato.webp" class="photo">
                </div>
                <div class="info-area">
                    <p><b>Nome:</b> <?= $info['nome'] ?></p>
                    <p><b>Idade:</b> <?= $info['idade'] ?></p>
                    <p><b>Redes sociais:</b></p>
                    <ul>
                        <li><a href="<?= $info['redes_sociais']['linkedin'] ?>"><img src="./imgs/linkedin.svg" class="icon"></a></li>
                        <li><a href="<?= $info['redes_sociais']['instagram'] ?>"><img src="./imgs/instagram.svg" class="icon"></a></li>
                        <li><a href="<?= $info['redes_sociais']['github'] ?>"><img src="./imgs/github.svg" class="icon"></a></li>
                    </ul>
                </div>
            </div>
        </main>
    </body>
</html>