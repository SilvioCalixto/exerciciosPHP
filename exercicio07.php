<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 7</title>
</head>
<body>
<?php include('funcoes.php');?>
  <h1>Exercício 7</h1>
  <h2>Verificar Horários</h2>
  <form method="post">
    <label>Digite o primeiro horário: </label>
    <input type="number" name="hora1" id="hora1">
    <br>
    <label>Digite o segundo horário: </label>
    <input type="number" name="hora2" id="hora2">
    <br>
    <button type="submit">Calcular
      <?php
        $hora1     = $_POST['hora1'];
        $hora2     = $_POST['hora2'];
        $resultado = verificarHorario($hora1,$hora2);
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