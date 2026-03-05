<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Exercício 19</title>
</head>
<body>
<?php  include('funcoes.php');  ?>
    <div class="container">
        <div class="img">
            <h1>Exercício 19</h1>
            <br>
            <h2>Leia 10 números inteiros e armazene em um vetor. Mostre os pares.</h2>
            <br><br>
            <img src="img/Practicas-Programador-PHP-en-Sevilla.png" alt="">
        </div>
        
        <div id="form">
            
            <form method="POST">
                <?php
                  for($i = 1;$i <= 10;$i++){
                    echo "Valor $i: ";
                    echo "<br>";
                    echo "<input type='number' name='valores[]'><br>";
                  }
                ?>
                <button type="submit">Calcular</button>
                <?php
                    $resultado = '';
                    if (isset($_POST["valores"])) {
                      $valores = $_POST["valores"];
                      $resultado = mostrarPares($valores);
                      }
                ?>
                <br>
                <h3>
                    <?php
                        echo $resultado;
                        echo "";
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