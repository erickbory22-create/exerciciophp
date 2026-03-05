<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 16</title>
</head>
<body>
    <h1>Exercicio 16<h1>
     <?php include('funcoes.php'); ?> <!-- Chamar os metódos -->
    <form method="POST">
        <lapel>Digite sua idade:</label>
        <input type="number" name="idade" id="idade"/>
        <br><
        <button type="submit">Calcular
            <?php 
                $idade        = $_POST['idade'];
                $resultado    = idadesDois($idade);  
            ?>
         </button> 
        <br>

        <?php echo $resultado; ?>
</form>
<button><a href="index.php"> 
      Voltar
</button>   
</body>
</html>