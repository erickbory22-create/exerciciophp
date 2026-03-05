<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 6</title>
</head>
<body>
    <h1>Exercicio 6<h1>
     <?php include('funcoes.php'); ?> <!-- Chamar os metódos -->
    <form method="POST">
        <lapel>Digite a senha:</label>
        <input type="number" name="senha" id="senha"/>
        <br><
        <button type="submit">Calcular
            <?php 
                $senha        = $_POST['senha'];
                $resultado    = senhaValida($senha);  
            ?>
         </button> 
        <br>

        <?php echo $resultado; ?>
</body>
</html>