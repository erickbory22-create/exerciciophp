<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 18</title>
</head>
<body>
    <?php include('funcoes.php'); ?> <!-- Chamar os metódos -->
        <form method="POST">
            <lapel>Insira Número:</label>
            <input type="number" name="vetor[]" id="n1"/>
            <br><br>
            <label> Insira Número: </label>
            <input type="number" name="vetor[]" id="n2">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n3">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n4">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n5">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n6">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n7">
            <br><br>
             <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n8">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n9">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="vetor[]" id="n10">
            
           <button type="submit">Calcular

                <?php
                $vetor = $_POST['vetor'];
                vetorPar($vetor);
                
                ?>
                
            </button>
        </form>
    <button><a href="index.php">Voltar</button>
</body>
</html>