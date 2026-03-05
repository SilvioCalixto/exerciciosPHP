<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Exercício 18</title>
</head>
<body>
<?php  include('funcoes.php');  ?>
    <div class="container">
        <div class="img">
            <h1>Exercício 18</h1>
            <br>
            <h2>Leia 10 valores e calcule a média. Mostre os que estão acima dela. </h2>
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
                      $resultado = calcularMedias($valores);
                      }
?>
                <br>
                <h3>
                    <?php
                        echo $resultado;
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