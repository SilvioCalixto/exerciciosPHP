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
            <h1>Exercício 16</h1>
            <br>
            <h2>Verifique se um número é múltiplo de 3 e de 5 ao mesmo tempo. </h2>
            <br><br>
            <img src="img/Practicas-Programador-PHP-en-Sevilla.png" alt="">
        </div>
        
        <div id="form">
            
            <form method="POST">
                <label>Digite o número para verificação: </label>
                <input type="number" name="numero" id="numero"/>
                <br><br>

                <button type="submit">Calcular
                    <?php
                        $num1 = $_POST["numero"];
                        //fazer operação
                        $resultado = verificarMultiplo($num1);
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