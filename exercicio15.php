<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 15</title>
</head>
<body>
  <?php include('funcoes.php'); ?> <!-- Chamar os metódos -->
        <form method="POST">
            <lapel>Primeiro Número:</label>
            <input type="number" name="n1" id="n1"/>
            <br><br>
            <label> Segundo Número: </label>
            <input type="number" name="n2" id="n2">
            <br><br>
            <label>Terceiro Número:</label>
            <input type="number" name="n3" id="n3">
            <br><br>
            <button type="submit">Calcular
                <?php 
                    $a           = $_POST['n1'];
                    $b           = $_POST['n2'];
                    $c           = $_POST['n3'];
                    $resultado   = triangulo($a, $b, $c,);  
    ?>
        </button> 
          <?php echo $resultado; ?>
    </form>
    <button><a href="index.php">Voltar</button>
</body>
</html>