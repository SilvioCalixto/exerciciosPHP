<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Exercício 22</title>
</head>
<body>
<?php  include('funcoes.php');  ?>
    <div class="container">
        <div class="img">
            <h1>Exercício 22</h1>
            <br>
            <h2>Calcule a diferença entre o maior e o menor número de um vetor de 8 elementos. </h2>
            <br><br>
            <img src="img/Practicas-Programador-PHP-en-Sevilla.png" alt="">
        </div>
        
        <div id="form">
            
            <form method="POST">
                <?php
                  for($i = 1;$i <= 8;$i++){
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
                          $resultado = maiorMenorVetor($valores);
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