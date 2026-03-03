<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 10</title>
</head>
<body>
<?php include('funcoes.php');?>
  <h1>Exercício 11</h1>
  <h2>Classificar Idade</h2>
  <form method="post">
    <label>Digite a idade para que seja classificada: </label>
    <input type="number" name="idade" id="idade">
    <br>
    <br>
    <button type="submit">Calcular
      <?php
        $idade     = $_POST['idade'];
      
        $resultado = classificarPessoa($idade);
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