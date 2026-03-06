<?php

    function exercicio01($num1, $num2){
        return "A soma é:" .((int)$num1 + (int)$num2); // retorna o resultado da operaçaõ 
    }//fim do exercicio01

    //2. subtrair
    function subtarir($num1, $num2){
        return "A subtração é:" .((int)$num1 - (int)$num2);
    }//fim  do metódo 

    //3. multiplicação
    function multiplicacao($num1, $num2){
        return "A multiplicação é:" .((int)$num1 * (int)$num2);
    }//fim do metódo

    //4. divisao
    function divisao($num1, $num2){
        if($num2 == 0){    
            return "Impossivel dividir por zero!";
        }else if($num1 < 0 || $num2 < 0){
            return "Impossivel dividir por números negativos!";
        }else{
            return "A divisão é:" .((int)$num1 / (int)$num2);
        }//fim do if
    }

    //5. potencia
    function potencia ($num1, $num2){
            if($num2 < 0){
            return "Impossivel calcular a potencia!";
            }else{
            return "A potencia é:" .pow($num1, $num2);
            }//fim if
        }

    function raiz($num1){
        if($num1 < 0){
            return "impossivel calcular numero negativo";
        }else{
            return "A raiz é:" .sqrt((int)$num1);
        }
    }//fim do metodozinho 

    function bissexto($num1){
        if($num1 % 4 == 0 && $num1 % 100 != 0){
            return "o ano é bissexto!";
        }else{
            return "o ano nao é bissexto!";
        }
    }//fim do bissexto 


    //03. verificar se eum número esta entre 100 e 200
    function verificarNumero($inicio, $fim, $num){
        for($i=$inicio;$i <= $fim;$i++){
            if($i = (int)$num){
                return true;
            }
        }//fim do for
        return false;
    }// fim metodo

    //04. leia a idade e verifique se pode votar: >= 16 e < 18 facultativo; >= 18 obrigatorio.
    function podeVotar($idade){
        if($idade >= 16 && $idade < 18){
            return "Voce pode votar (voto facultativo)";
        }else if($idade >= 18){
            return "Voce deve votar!";
        }else{
            return "Voce nao pode votar!";
        }

    }    

    //05. LEia um número de 1 a 7 e mostre o dia da semana 
    function diaDasemana($num){
        switch($num){
            case 1:
                return "Domingo";
                break;//Encerra o switch
            case 2:
                 return "Segunda";
                break;//Encerra o switch
            case 3:
                 return "Terça";
                break;//Encerra o switch
            case 4:
                 return "Quarta";
                break;//Encerra o switch
            case 5:
                 return "Quinta";
                break;//Encerra o switch
            case 6:
                 return "Sexta";
                break;//Encerra o switch
            case 7:
                 return "Sábado";
                break;//Encerra o switch
            default:
                return "O número informado é invalido";
                break;
            }
    }

    //06. Verifique se uma senha digitada é valida
    function senhaValida($senha){
        $senhaBD = 123;
        if($senhaBD == $senha){
            return "BEm vindo";
        }else{
            return "Senha";
        }
    }//fim

    //07. maior hora
    function maiorHora($primeiro, $segundo){
        if ($primeiro > $segundo){
            return "$primeiro é maior que $segundo";
        }else{
            return "$segundo é maior que $primeiro";
        }
    }//fim

    function calcularMedia($primeiro, $segundo, $terceiro, $quarto, $quinto){
        $media = ((int)$primeiro+(int)$segundo+(int)$terceiro+(int)$quarto+(int)$quinto)/5;
        return "a media é: $media";
    }

    //08. ate que ultrapasse 100
    function somaValores($num1,$num2,$num3,$num4,$num5){
        $soma =  (int)$num1+(int)$num2+(int)+(int)$num3+(int)$num4+(int)$num5;
        return "A Soma chegou a: $soma";
    }//fim

    //09. senhas
    function senhaLida($senha){
        $senhaBD = 123;
        if($senhaBD == $senha){
            return "Bem vindo";
        }else{
            return "Senha";
        }
    }//fim

    //10. idades
    function idades($idade){
        if ($idade <= 12){
            return "Criança";
        }else if($idade > 12 && $idade < 18){
            return"Jovem";
        }else if($idade > 18 && $idade < 60){
            return "Adulto";
        }else if($idade > 60){
            return "Idoso";
        }
    }//fim

    //11. par ou impar
    function num($num){
        if ($num % 2 == 0 ){
            return "par";
        }else{
            return "impar";
        }
    }

    //12. o maior entre eles 
    function numeroMaior($num1, $num2){
        if ($num1 > $num2){
            return "$num1 é maior que $num2";
        }else{
            return "$num2 é maior que $num1";
        }    
    }
        
    //13.mostra 100 1º's num
    function osCemPrimeiros(){
         for($i=0;$i<=100;$i++){
            echo "<br>".$i;
        }
    }

    //14. multiplo de 3 e 5 
    function multiplo($num){
        if ($num % 3 == 0 && $num % 5 == 0){
            return "O numero é multiplo de 3 e 5";
        } else {
            return "O numero NAO é multiplo de 3 e 5";
        }
    }

 

    //15. triangulo, equilatero, isosceles, escaleno
    function triangulo($a,$b,$c){
        if($a + $b > $c && $a + $c > $b && + $b > $a){
            if ($a == $b && $b == $c){
                return"equilatero";
            }
            elseif($a==$b||$a==$c||$b==$c){
                return "isosceles";
            }
            else{
                return "escaleno";
            }

        } else {
            return "isso não é um triangulo";
        }

    }

    //16. idades infinitas
    function idadesDois($idade){
        if ($idade <= 0){
            return "idade invalida";
        }else if($idade < 12){
            return "Criança";
        }else if($idade > 12 && $idade < 18){
            return"Jovem";
        }else if($idade > 18 && $idade < 60){
            return "Adulto";
        }else if($idade > 60){
            return "Idoso";
        }
    }    

    // 17. media de 10 
    function mediaValores($v1,$v2,$v3,$v4,$v5,$v6,$v7,$v8,$v9,$v10){

    $media = ($v1+$v2+$v3+$v4+$v5+$v6+$v7+$v8+$v9+$v10)/10;

    if($v1>$media) echo $v1;
    if($v2>$media) echo $v2;
    if($v3>$media) echo $v3;
    if($v4>$media) echo $v4;
    if($v5>$media) echo $v5;
    if($v6>$media) echo $v6;
    if($v7>$media) echo $v7;
    if($v8>$media) echo $v8;
    if($v9>$media) echo $v9;
    if($v10>$media) echo $v10;

}

    //18.vetor e mostrar pares
    function vetorPar($vetor){
        for($i = 0; $i < 10; $i++){
            if((int)$vetor[$i] % 2 ==  0){
                echo $vetor[$i];
            }
        }
    }

    //19. matriz 4x4
    function mostrarMatriz($matriz){
        for($i=0; $i < 3; $i++){
            for($j=0; $j < 3; $j++){
                echo $matriz[$i][$j]."<br>";
            }
        }
        
    }

    //20. matriz 3x3 e mostrar a diagonal principal
    function diagonalPrincipal($matriz){
        for($i = 0; $i < 3; $i++){
            for($j = 0; $j < 3; $j++){
                if($i == $j){
                    echo $matriz[$i][$j]." ";
                }
            }
            echo "<br>";
        }
    }

    //21. matriz 4x4 e exibir maior linha
    function linhaMaior($matriz){
        for($j = 0; $i < 3; $i++){
            for($j = 0; $j < 3; $i++){
                
            }
               }
    }
            
                
                


      

?>