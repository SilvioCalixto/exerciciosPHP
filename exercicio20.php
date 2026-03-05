<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Exercício 20</title>
</head>
<body>
<?php  include('funcoes.php');  ?>
    <div class="container">
        <div class="img">
            <h1>Exercício 20</h1>
            <br>
            <h2> Crie dois vetores de 10 posições e preencha um com a soma e outro com a multiplicação entre eles.</h2>
            <br><br>
            <img src="img/Practicas-Programador-PHP-en-Sevilla.png" alt="">
        </div>
        
        <div id="form">
            
            <form method="POST">
                <?php
                  echo "<label>Vetor 1</label>";
                  echo "<br>";
                  for($i = 1;$i <= 10;$i++){
                    echo "Posição $i: ";
                    echo "<br>";
                    echo "<input type='number' name='valores1[]'><br>";
                  }
                  echo "<br>";
                  echo "<label>Vetor 2</label>";
                  echo "<br>";
                  for($i = 1;$i <= 10;$i++){
                    echo "Posição $i: ";
                    echo "<br>";
                    echo "<input type='number' name='valores2[]'><br>";
                  }

                ?>
                <button type="submit">Calcular</button>
                <br><br>
                <?php
                    $resultado = '';
                    $valores1 = '';
                    $valores2 = '';
                    if (isset($_POST["valores1"])  && isset($_POST["valores2"])) {
                      $valores1 = $_POST["valores1"];
                      $valores2 = $_POST["valores2"];
                      
                      }
                ?>
                <br>
                <h3>
                    <?php
                        multiplicarSomarVetor($valores1,$valores2);
                    ?>
                </h3>
                <br>
            </form>
            <br><br>
            <button><a href="index.php">Voltar</a></button>
        </div>
    </div>
</body>
</html>