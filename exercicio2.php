<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 2</title>
</head>
<body>
    <?php include('funcoes.php'); ?>
    <h1>Exercicio 2</h1>
    <br>
    <h1>Verifique se o ano é bissexto</h1>
    <br> 
     <form method="POST">
        <lapel>Primeiro Número:</label>
        <input type="number" name="ano" id="ano"/>
        <br>
        <button type="submit">Calcular
            <?php 
                $ano       = $_POST['ano'];
                $resultado = bissexto($ano);

            ?>
        </button> 
        <br>

        <?php echo $resultado; ?>
     </form> 
    <button><a href="index.php"> Voltar </a></button>
</body>
</html>