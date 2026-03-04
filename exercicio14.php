<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Exercício </title>
</head>
<body>
<?php  include('funcoes.php');  ?>
    <div class="container">
        <div class="img">
            <h1>Exercício 14</h1>
            <br>
            <h2>14.Imprima os números de 1 a 100 com para. </h2>
            <br><br>
            <img src="img/Practicas-Programador-PHP-en-Sevilla.png" alt="">
        </div>
        
        <div id="form">
            
            <form method="POST">
            <h2>14.Imprima os números de 1 a 100 com para. </h2>
                <br><br>
                <button type="submit">Calcular
                    <?php
                        //fazer operação
                        $resultado = imprimirNumero();
                    ?>
                </button>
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