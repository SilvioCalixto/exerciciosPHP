<?php

function exercicio01($num1, $num2){
    return "A soma é: ".((int)$num1 + (int)$num2);
} //fim do exercício01  

function subtrair($num1, $num2){
    return "A subtração é: ".((int)$num1 - (int)$num2);
}

function multiplicacao($num1, $num2){
    return "A multiplicação é: ".((int)$num1 * (int)$num2);
}

function divisao($num1, $num2){
    if ($num2 == 0) {
        return "Impossível dividir por zero!";
    } else if ($num1 < 0 || $num2 < 0) {
        return "Impossível dividir por número negativo!";
    } else {
        return "A divisão é: ".((int)$num1 / (int)$num2);
    }
}

function potencia($num1, $num2){
    if ($num2 < 0) {
        return "Impossível calcular a potência";
    } else {
        return "A potência é: ".pow((int)$num1, (int)$num2);
    }
}

function raiz($num1){
    if($num1 < 0){
        return "Impossível calcular raiz de número negativo";
    }else {
        return "A raiz é: ".sqrt((int)$num1);
    }
    
}
// 2 Exercicio 2


function bissexto($ano) {
    if($ano % 4  == 0 && $ano % 100 != 0) {
        return "O ano é bissexto.";
    }else{
        return "O ano não é bissexto";
    }
}

// 3. Verificar se um número está entre cem e duzentos

function verificarNumero($inicio, $fim, $num) {
    for($i=$inicio; $i <= $fim; $i++) {
        if($i == (int)$num) {
            return true;
        }

    }
    return false;
}

//4. Leia a idade e verifique se pode Voltar >= 16 e < 18 facultativo; >= Obrigatorio

function podeVotar($idade) {
    if($idade >= 16 && $idade <18) {
        return "Você pode votar (Voto Facultativo)";
    }else if($idade >= 18) {
        return "Você tem que votar";
    }else {
        return "Você não precisa votar";
    }      
}

//5. Leia um número de 1 a 7 e mostre o dia da semana

function diaDaSemana($num) {
    switch((int)$num){
        case 1:
            return "Domingo";
        break;
        case 2:
            return "Segunda-Feira";
        break;
        case 3:
            return "Terça-feira";
        break;
        case 4:
            return "Quarta-feira";
        break;
        case 5:
            return "Quinta-feira";
        break;
        case 6:
            return "Sexta-feira";
        break;
        case 7:
            return "Sábado";
        break;
        default:
            return "O número informado é inválido!";
            break;
    }
}

//6. Verifique se uma senha digitada é válida

function verificarSenha($senha) {
    $acesso = 12345;
        if($senha != $acesso) {
            return "Senha Incorreta";
        } else {
            return "Senha correta, acesso permitido!";
        }
    } 
//7. Verifique qual horário é mais tarde

function verificarHorario($hora1,$hora2){
    if ((float)$hora1 > (float)$hora2) {
        return "Primeiro horário é mais tarde";
    }else {
        return "Segundo horário é mais tarde";
    }
}

//8. Leia 5 números e calcule a média

function calcularMedia($n1,$n2,$n3,$n4,$n5) {
    $media = ($n1 + $n2 + $n3 + $n4 + $n5) / 5;

    return " A média $media";
}

//9. Leia números até que a soma ultrapasse 100

function calcularSoma($n1) {
    $soma = 0;
    do {
        $soma += $n1;

    }while ($soma <= 100);

    return "O total de números é $soma";
}

//10. Solicite senhas até que uma válida seja informada

function checarSenha($senha) {
    $acesso = 12345;

    while($senha != $acesso) {
        echo "Digite a senha corretamente!";
    }

    return "Senha correta, acesso permitido";
}

//11. Classifique uma pessoa com base na idade: criança, jovem, adulto, idoso.

function classificarPessoa($idade) {
    switch($idade) {
        case $idade < 12:
            return "Criança";
        break;
        case $idade < 18:
            return "Jovem";
        break;
        case $idade < 59:
            return "Adulto";
        break;
        case $idade < 12:
            return "Idoso";
        break;
        default:
            return "O número informado é inválido!";
            break;
    }
}

//12. Verifique se um número é par ou impar

function verificarPar($num) {
    if ($num % 2 == 0) {
        return "O número é par";
    }else {
        return "O número é impar";
    }
}

//13.Leia dois números e exiba o maior deles.

function maiorNumero($num1,$num2) {
    if($num1 > $num2) {
        return "$num1 É maior que $num2.";
    }else {
        return "$num2 É maior que $num1.";
    }
}

// 14.Imprima os números de 1 a 100 com para. 

function imprimirNumero() {
    for($i=1;$i <= 100;$i++) {
        echo $i;
        echo " ";
    }
}

//15.Leia três valores e verifique se formam um triângulo. Classifique como equilátero, isósceles ou escaleno.

function verificarTriangulo($valor1,$valor2,$valor3) {
    if($valor1 + $valor2 > $valor3 || $valor1 + $valor3 > $valor2 || $valor2 + $valor3 > $valor1){
        if($valor1 == $valor2 && $valor1 == $valor3) {
            return "Triângulo Equilátero";
        }
        else if ($valor1 == $valor2 || $valor1 == $valor3 || $valor2 == $valor3){
            return "Triângulo Isósceles";
        }else {
            return "Triângulo Escaleno";
        }

    }else {
        return "Valores não formam um triângulo.";
    }
}

// 16.Verifique se um número é múltiplo de 3 e de 5 ao mesmo tempo. 

function verificarMultiplo($num) {
    if($num % 3 == 0 && $num % 5 == 0) {
        return "$num é múltiplo de três e cinco";
    }else {
        return "$num não é múltiplo de três e cinco";
    }
}

// 17.Leia idades com enquanto até uma idade negativa ser digitada. Mostre a média. 

function idadeNegativa($idade) {
    do {
        echo '
            <form method="POST">
                <label>Idade: </label>
                <input type="number" name="idade">
                <input type="submit" value="Enviar">
            </form>
            ';
        
    }while ($idade < 0);
}

//18. Leia 10 valores e calcule a média. Mostre os que estão acima dela. 

function calcularMedias( array $valores) {
    $soma = 0;
    $media = 0;
    for($i = 0;$i < count($valores);$i++){
        $soma += (float)$valores[$i];
    }
    $media = $soma / count($valores);
    return "A média é de $media.";

}

//19. Leia 10 números inteiros e armazene em um vetor. Mostre os pares. 

function mostrarPares(array $numeros) {

    foreach($numeros as $numero) {
        if ($numero % 2 == 0) {
            echo "$numero é par. <br>";
        }
    }
}

//20. Crie dois vetores de 10 posições e preencha um com a soma e outro com a multiplicação entre eles.

function multiplicarSomarVetor($vetor1,$vetor2) {
    $soma = [];
    $multi = [];
    for($i = 0;$i < count($vetor1);$i++){

        $soma[$i] = $vetor1[$i] + $vetor2[$i];
        echo " $vetor1[$i] + $vetor2[$i] = $soma[$i] <br>";
        $multi[$i] = $vetor1[$i] * $vetor2[$i];
        echo " $vetor1[$i] * $vetor2[$i] = $soma[$i]";
    }
}

//21. Leia 15 números e mostre quantos são negativos. 

function mostrarNegativos( array $vetor) {
    foreach($vetor as $i) {
        if ($i < 0 ) {
            echo "$i é um número negativo.";
            echo"<br>";
        }
    }
}

//22.Calcule a diferença entre o maior e o menor número de um vetor de 8 elementos. 

function maiorMenorVetor($vetor) {
    $maior = $vetor[0];
    $menor = $vetor[0];

    foreach($vetor as $i) {
        

        if($i < $menor) {
            $menor = $i;
        }
        if($i > $maior) {
            $maior = $i;
        }

    }
    $dif = $maior - $menor;
    echo "$maior é o maior número do vetor, $menor é o menor e a diferença entre ambos é $dif.";
}

//23.Leia 10 números e armazene apenas os que forem múltiplos de 5. 

function multiplosCinco($vetor) {
    $mult = [];
    foreach($vetor as $i) {
        if ($i % 5 == 0) {
            $mult[] = $i;
        }
        
    }
    print_r($mult);
}

// 24. Leia 8 números e exiba o maior valor e sua posição. 

function maiorValor($vetor) {
    $maior = $vetor[0];
    $posicao = 0;
    for($i = 0;$i < count($vetor);$i++) {
        if($i > $maior) {
            $maior = $vetor[$i];
            $posicao = $i;
        }
    }
    echo "O maior número é $maior  e sua posição é $i";
}

//25.Crie uma matriz 4x4. 

function mostrarMatriz($matriz) {
    for($i = 0;$i < count($matriz);$i++){
        for($j = 0;$j < count($matriz);$j++){
            echo $matriz[$i][$j]." ";
        }
        echo "<br>";
    }
}

//26.Crie uma matriz identidade 4x4. 

function matrizIdentidade() {
    for($i = 0;$i < 5;$i++){
        for($j = 0;$j < 5;$j++) {
            if($i == $j) {
                $matriz[$i][$j] = 1;
            }else {
                $matriz[$i][$j] = 0;
            }
        }
    }
    echo mostrarMatriz($matriz);
}

//27.Leia uma matriz 3x3 e imprima sua diagonal principal. 

function exibirDiagonal($matriz) {
    echo mostrarMatriz($matriz);
    echo "<br>";
    for($i = 0;$i < count($matriz);$i++) {
        for($j = 0;$j < count($matriz);$j++){
            if($i == $j) {
                echo $matriz[$i][$j]." ";
            }
        }
    }

}

//28.Leia uma matriz 4x4 e exiba a maior linha (com maior soma). 

function maiorLinha($matriz) {
    echo mostrarMatriz($matriz);
    echo "<br>";
    $linha1 = 0;
    $linha2 = 0;
    $linha3 = 0;
    for($i = 0;$i < count($matriz);$i++) {
        for($j = 0;$j <count($matriz);$j++){
            if ($i == 0){
                $linha1 +=  $matriz[$i][$j];
            }
            else if($i == 1){
                $linha2 += $matriz[$i][$j];
            }else{
                $linha3 += $matriz[$i][$j];
            }
        }
    }
}