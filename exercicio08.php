<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 8</title>
</head>
<body>
<?php include('funcoes.php');?>
  <h1>Exercício 8</h1>
  <h2>Calcular média</h2>
  <form method="post">
    <label>Digite o primeiro número: </label>
    <input type="number" name="n1" id="n1">
    <br>
    <label>Digite o segundo número: </label>
    <input type="number" name="n2" id="n2">
    <br>
    <label>Digite o terceiro número: </label>
    <input type="number" name="n3" id="n3">
    <br>
    <label>Digite o quarto número: </label>
    <input type="number" name="n4" id="n4">
    <br>
    <label>Digite o quinto número: </label>
    <input type="number" name="n5" id="n5">
    <br>
    <button type="submit">Calcular
      <?php
        $n1     = $_POST['n1'];
        $n2     = $_POST['n2'];
        $n3     = $_POST['n3'];
        $n4     = $_POST['n4'];
        $n5     = $_POST['n5'];
      
        $resultado = calcularMedia($n1,$n2,$n3,$n4,$n5);
      ?>

    </button>
  </form>
    <h1>
      <?php   
          echo $resultado;
      ?>
    </h1>

  <br><br>
  <button><a href="index.php">Voltar</a></button> 
</body>
</html>