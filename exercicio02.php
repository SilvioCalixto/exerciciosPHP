<!DOCTYPE html>
<html lang="ept-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="css/style.css">
  <title>Exercício 2</title>
</head>

<body>
  <?php include('funcoes.php');  ?>
  <div class="container">
    <div class="img">
      <h1>Exercício 02</h1>
      <br>
      <h2>Verifique se um ano é bissexto</h2>
      <br><br>
      <img src="img/Practicas-Programador-PHP-en-Sevilla.png" alt="">
    </div>

    <div id="form">
    <form method="POST">
      <label>Informe o ano: </label>
      <input type="number" name="ano" id="ano">
      <br>
      <button type="submit">Calcular
        <?php
        $ano = $_POST["ano"];
        $resultado = bissexto($ano);
        ?>
      </button>
      <br>
      <h1>
        <?php
        echo $resultado;
        ?>
      </h1>
      <br>
    </form>
    <br><br>
    <button><a href="index.php">Voltar</a></button>
  </div>
  </div>

</body>

</html>