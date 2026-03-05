<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 5</title>
</head>
<body>
     <?php include('funcoes.php'); ?> <!-- Chamar os metódos -->
    <form method="POST">
        <lapel>Informe um número (De 1 a 7):</label>
        <input type="number" name="dia" id="dia"/>
        <br><
        <button type="submit">Calcular
            <?php 
                $num        = $_POST['dia'];
                $resultado  = diaDasemana($num);  
            ?>
         </button> 
        <br>

        <?php echo $resultado; ?>
</body>
</body>
</html>