<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 01</title>
</head>  
<body>
    <?php include('funcoes.php'); ?>

    <h1>Exercicio 1</h1>
    <br>
    <h2> receba dois números e retorne a soma a eles</h2>
    <br><br>
    <form method="POST">
        <lapel>Primeiro Número:</label>
        <input type="number" name="primeiroNumero" id="primeiroNumero"/>
        <br><br>
        <label> Segundo Número: </label>
        <input type="number" name="segundoNumero" id="segundoNumero">
        <br><br>
        <button type="submit"> Calcular 
            <?php
                $num1 = $_POST["primeiroNumero"];
                $num2 = $_POST["segundoNumero"];
                //Fazer a operação
                $resultado = exercicio01($num1,$num2);
                $subtracao = subtarir($num1, $num2);
                $multiplicacao = multiplicacao($num1, $num2);
                $divisao= divisao($num1, $num2);
                $potencia = potencia($num1, $num2);
                $raiz1 = raiz($num1);
                $raiz2 = raiz($num2);
            ?>
        </button>
        <h1>
            <?php
                echo $resultado; 

            ?>
        <h1>
        <br>
        <h1>
            <?php
            echo $subtracao; 
            ?> 
        </h1>
        <br>
        <h1>
            <?php
            echo $multiplicacao; 
            ?> 
        </h1>
        <br>
        <h1>
            <?php
            echo $divisao; 
            ?> 
        </h1>
        <br>
        <h1>
            <?php
            echo $potencia; 
            ?> 
        </h1>
        <br>
        <h1>
            <?php
            echo $raiz1; 
            ?> 
        </h1>
        <br>
        <h1>
            <?php
            echo $raiz2; 
            ?> 
        </h1>

    </form>
    <br><br>
    <button><a href="index.php"> Voltar </a></button>

</body>
</html>