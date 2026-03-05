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
            <lapel>Insira Número:</label>
            <input type="number" name="vetor[]" id="n1"/>
            <br>
            <label> Insira Número: </label>
            <input type="number" name="vetor[]" id="n2">
            <br>
            <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n3">
            <br>
            <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n4">
            <br>
            <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n5">
            <br>
            <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n6">
            <br>
            <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n7">
            <br>
             <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n8">
            <br>
            <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n9">
            <br>
            <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n10">
            
            <button type="submit">Calcular
                <?php 
                    $vetor     = $_POST['vetor'];
                    $resultado = vetorPar($vetor);  
    ?>
        </button> 
          <?php echo $resultado; ?>
    </form>
    <button><a href="index.php">Voltar</button>
</body>
</html>