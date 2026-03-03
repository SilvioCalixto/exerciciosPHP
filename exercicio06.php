<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 6</title>
</head>
<body>
<?php include('funcoes.php');?>
  <h1>Exercício 5</h1>
  <h2>Verificar senha</h2>
  <form method="post">
    <label>Digite a senha: </label>
    <input type="number" name="senha" id="senha">
    <br>
    <button type="submit">Calcular
      <?php
        $senha     = $_POST['senha'];
        $resultado = verificarSenha($senha);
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