<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 4</title>
</head>
<body>
  <?php include('funcoes.php');?>
  <h1>Exercício 4</h1>
  <h2>Leia a idade e verifique se pode votar</h2>
  <form method="post">
    <label>Informe a sua idade: </label>
    <input type="number" name="idade" id="idade">
    <br>
    <button type="submit">Calcular
      <?php
        $idade     = $_POST['idade'];
        $resultado = podeVotar($idade);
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