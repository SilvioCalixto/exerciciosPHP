<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 12</title>
</head>
<body>
<?php include('funcoes.php');?>
  <h1>Exercício 12</h1>
  <h2>Verificar se é par</h2>
  <form method="post">
    <label>Digite o número: </label>
    <input type="number" name="numero" id="numero">
    <br>
    <br>
    <button type="submit">Calcular
      <?php
        $numero     = $_POST['numero'];
      
        $resultado = verificarPar($numero);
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