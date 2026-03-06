<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Exercício 28</title>
</head>
<body>
<?php  include('funcoes.php');  ?>
    <div class="container">
        <div class="img">
            <h1>Exercício 28</h1>
            <br>
            <h2> Leia uma matriz 4x4 e exiba a maior linha (com maior soma). 
</h2>
            <br><br>
            <img src="img/Practicas-Programador-PHP-en-Sevilla.png" alt="">
        </div>
        
        <div id="form">
            
            <form method="POST">
                <?php

                  for($i=0;$i<=3;$i++){
                     for($j=0;$j<=3;$j++){
                      echo "Posição $i.$j ";
                      echo "<br>";
                      echo "<input type='number' name='valores[$i][$j]'><br>";
                      }
                      echo "<br>";       
                  }
                ?>
                <button type="submit">Calcular</button>
                <br><br>
                <h3>
                    <?php
                        $resultado = '';
                        if (isset($_POST["valores"])) {
                          $valores = $_POST["valores"];
                          $resultado = exibirDiagonal($valores);
                          }
                    ?>
                </h3>
                <br>
                <br>
            </form>
            <br><br>
            <button><a href="index.php">Voltar</a></button>
        </div>
    </div>
</body>
</html>