<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 5</title>
</head>
<body>
<?php include('funcoes.php');?>
  <h1>Exercício 5</h1>
  <h2>Digite um número para verificar qual o dia</h2>
  <form method="post">
    <label>Digite o número: </label>
    <input type="number" name="numero" id="numero">
    <br>
    <button type="submit">Calcular
      <?php
        $num     = $_POST['numero'];
        $resultado = diaDaSemana($num);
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