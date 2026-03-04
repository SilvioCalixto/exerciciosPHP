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
            <h1>Exercício 15</h1>
            <br>
            <h2>Leia três valores e verifique se formam um triângulo. Classifique como equilátero, isósceles ou escaleno.</h2>
            <br><br>
            <img src="img/Practicas-Programador-PHP-en-Sevilla.png" alt="">
        </div>
        
        <div id="form">
            
            <form method="POST">
                <label>Primeiro Valor: </label>
                <input type="number" name="primeiroValor" id="primeiroValor"/>
                <br><br>
                <label>Segundo Valor: </label>
                <input type="number" name="segundoValor" id="segundoValor"/>
                <br><br>
                <label>Terceiro Valor: </label>
                <input type="number" name="terceiroValor" id="terceiroValor"/>
                <br><br>
                <button type="submit">Calcular
                    <?php
                        $valor1 = $_POST["primeiroValor"];
                        $valor2 = $_POST["segundoValor"];
                        $valor3 = $_POST["terceiroValor"];
                        //fazer operação
                        $resultado = verificarTriangulo($valor1,$valor2,$valor3);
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