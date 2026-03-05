<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 4</title>
</head>
<body>
     <?php include('funcoes.php'); ?> <!-- Chamar os metódos -->
    <form method="POST">
        <lapel>informe Idade:</label>
        <input type="number" name="idade" id="idade"/>
        <br><
        <button type="submit">Calcular
            <?php 
                $idade      = $_POST['idade'];
                $resultado  = podeVotar($idade);  
            ?>
         </button> 
        <br>

        <?php echo $resultado; ?>
</body>
</html>