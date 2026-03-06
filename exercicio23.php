<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Exercício 23</title>
</head>
<body>
<?php  include('funcoes.php');  ?>
    <div class="container">
        <div class="img">
            <h1>Exercício 23</h1>
            <br>
            <h2>Leia 10 números e armazene apenas os que forem múltiplos de 5.</h2>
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
                <br><br>
                <h3>
                    <?php
                        $resultado = '';
                        if (isset($_POST["valores"])) {
                          $valores = $_POST["valores"];
                          $resultado = multiplosCinco($valores);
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