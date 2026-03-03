<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 9</title>
</head>
<body>
<?php include('funcoes.php');?>
  <h1>Exercício 9</h1>
  <h2>Calcular média</h2>
  <form method="post">
    <label>Digite um número até que a soma ultrapasse 100: </label>
    <input type="number" name="n1" id="n1">
    <br>
    <br>
    <button type="submit">Calcular
      <?php
        $n1     = $_POST['n1'];
      
        $resultado = calcularSoma($n1);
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