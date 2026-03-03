<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 10</title>
</head>
<body>
<?php include('funcoes.php');?>
  <h1>Exercício 10</h1>
  <h2>Calcular média</h2>
  <form method="post">
    <label>Digite senha té que uma válida seja inserida: </label>
    <input type="number" name="senha" id="senha">
    <br>
    <br>
    <button type="submit">Calcular
      <?php
        $senha     = $_POST['senha'];
      
        $resultado = checarSenha($senha);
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