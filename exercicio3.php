<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 3</title>
</head>
<body>
    <? include('funcoes.php'); ?> <!-- Chamar os metódos -->
    <form method="POST">
        <lapel>Primeiro Número:</label>
        <input type="number" name="primeiroNumero" id="primeiroNumero"/>
        <br><br>
        <label> Segundo Número: </label>
        <input type="number" name="segundoNumero" id="segundoNumero">
        <br><br>
         <label>Número de busca:</label>
         <input type="number" name="terceiroNumero" id="terceiroNumero">
        <br><br>
        <button type="submit">Calcular
            <?php 
                $primeiroNumero      = $_POST['primeiroNumero'];
                $segundoNumero       = $_POST['segundoNumero'];
                $numero              = $_POST['terceiroNumero'];
                $resultado           = verificarNumero($primeiroNumero, $segundoNumero, $numero);  
            ?>
        </button> 
        <?php 
            if($resultado == true){
                echo "O $numero esta no intervalo entre $primeiroNumero e $segundoNumero";
            }else{
                echo "O $numero não esta nao intervalo entre $primeiroNumero e $segundoNumero";
            }   
        ?>

    </form>
</body>
</html>