<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
            <label>Quarto Número:</label>
            <input type="number" name="n4" id="n4">
            <br><br>
            <label>Quinto Número:</label>
            <input type="number" name="n5" id="n5">
            <br><br>
            <button type="submit">Calcular
                <?php 
                    $num1      = $_POST['n1'];
                    $num2      = $_POST['n2'];
                    $num3      = $_POST['n3'];
                    $num4      = $_POST['n4'];
                    $num5      = $_POST['n5'];
                    $resultado = somaValores($num1, $num2, $num3, $num4, $num5);  
    ?>
        </button> 
          <?php echo $resultado; ?>
    </form>
    <button><a href="index.php">Voltar</button>
</body>
</html>