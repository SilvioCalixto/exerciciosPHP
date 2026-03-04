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
        
    }while ($idade < 0);
}