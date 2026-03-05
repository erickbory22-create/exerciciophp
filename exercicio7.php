<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 7</title>
</head>
<body>
    <?php include('funcoes.php'); ?> <!-- Chamar os metódos -->
    <form method="POST">
        <lapel>Informe o Horario:</label>
        <input type="number" name="hora1" id="hora1"/>
        <br><br>
        <label> Informe o Horario: </label>
        <input type="number" name="hora2" id="hora2"/>
        <br><br>
        
        <button type="submit">Calcular
            <?php 
                $primeiro  = $_POST['hora1'];
                $segundo   = $_POST['hora2'];
                $resultado = maiorHora($primeiro, $segundo);  
            ?>
        </button> 
         <?php echo $resultado; ?>
    </form>
</body>
</html>