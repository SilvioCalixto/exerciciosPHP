<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Exercício 13</title>
</head>
<body>
<?php  include('funcoes.php');  ?>
    <div class="container">
        <div class="img">
            <h1>Exercício 13</h1>
            <br>
            <h2>Leia dois números e exiba o maior deles:</h2>
            <br><br>
            <img src="img/Practicas-Programador-PHP-en-Sevilla.png" alt="">
        </div>
        
        <div id="form">
            
            <form method="POST">
                <label>Primeiro Número: </label>
                <input type="number" name="primeiroNumero" id="primeiroNumero"/>
                <br><br>
                <label>Segundo Número: </label>
                <input type="number" name="segundoNumero" id="segundoNumero"/>
                <br><br>
                <button type="submit">Calcular
                    <?php
                        $num1 = $_POST["primeiroNumero"];
                        $num2 = $_POST["segundoNumero"];
                        //fazer operação
                        $resultado = maiorNumero($num1,$num2);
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