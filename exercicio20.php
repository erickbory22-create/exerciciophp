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
            <input type="number" name="matriz[0][0]" id="n1"/>
            <br><br>
            <label> Insira Número: </label>
            <input type="number" name="matriz[0][1]" id="n2">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="matriz[0][2]" id="n3">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="matriz[1][0]" id="n4">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="matriz[1][1]" id="n5">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="matriz[1][2]" id="n6">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="matriz[2][0]" id="n7">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="matriz[2][1]" id="n8">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="matriz[2][2]" id="n9">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="matriz[3][0]" id="n9">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="matriz[3][1]" id="n6">
            <br><br>
            <label>Insira Número:</label>
            <input type="number" name="matriz[3][2]" id="n6">
            <br><br>
            <button type="submit">Calcular</button><br>
                <?php
                    $vetor = $_POST['matriz'];
                    diagonalPrincipal($vetor);
                ?>
        </form>
    <button><a href="index.php">Voltar</button>
</body>
</html>