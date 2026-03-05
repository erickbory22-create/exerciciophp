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
            <label>Sexto Número:</label>
            <input type="number" name="n6" id="n6">
            <br><br>
            <label>Setimo Número:</label>
            <input type="number" name="n7" id="n7">
            <br><br>
             <label>Oitavo Número:</label>
            <input type="number" name="n8" id="n8">
            <br><br>
            <label>Nono Número:</label>
            <input type="number" name="n9" id="n9">
            <br><br>
            <label>Decímo Número:</label>
            <input type="number" name="n10" id="n10">
            <br><br>
            <button type="submit">Calcular
                <?php 
                    $v1       = $_POST['n1'];
                    $v2       = $_POST['n2'];
                    $v3       = $_POST['n3'];
                    $v4       = $_POST['n4'];
                    $v5       = $_POST['n5'];
                    $v6       = $_POST['n6'];
                    $v7       = $_POST['n7'];
                    $v8       = $_POST['n8'];
                    $v9       = $_POST['n9'];
                    $v10      = $_POST['n10'];

                    $resultado = somaValores($v1,$v2,$v3,$v4,$v5,$v6,$v7,$v8,$v9,$v10);  
    ?>
        </button> 
          <?php echo $resultado; ?>
    </form>
    <button><a href="index.php">Voltar</button>
</body>
</html>