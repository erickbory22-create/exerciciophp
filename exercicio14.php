<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 14</title>
</head>
<body>
<
  <?php include('funcoes.php'); ?> <!-- Chamar os metódos -->
        <form method="POST">
            <lapel>Primeiro Número:</label>
            <input type="number" name="n1" id="n1"/>
            <br><br>

            <button type="submit">Calcular
                <?php 
                    $num    = $_POST['n1'];
                    $resultado   =  multiplo($num);  
    ?>
        </button> 
          <?php echo $resultado; ?>
    </form>
    <button><a href="index.php">Voltar</button>
</body>
</html>