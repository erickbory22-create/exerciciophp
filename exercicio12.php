<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 12</title>
</head>
<body>
    <?php include('funcoes.php'); ?>
    <form method="POST">
        <lapel>Primeiro Número:</label>
        <input type="number" name="primeiroNumero" id="primeiroNumero"/>
        <br><br>
        <label> Segundo Número: </label>
        <input type="number" name="segundoNumero" id="segundoNumero">
        <br><br>
        <button type="submit">Calcular
            <?php 
                $num1                = $_POST['primeiroNumero'];
                $num2                = $_POST['segundoNumero'];
                $resultado           = numeroMaior($num1, $num2);
            ?>  
        </button> 
         <?php echo $resultado; ?>
    </form>
</body>
</html>