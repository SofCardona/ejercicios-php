<?php
/**
 * Ejercicios de Lógica en PHP
 * Autor: Stefany
 * 
 * Este archivo contiene 3 funciones:
 * 1. Generar la serie Fibonacci
 * 2. Verificar si un número es primo
 * 3. Determinar si una cadena es palíndromo
 * 
 * Incluye ejemplos de uso al final para probar cada función.
 */

// =====================================================
// 1. Serie Fibonacci
// =====================================================
/**
 * Genera los primeros n términos de la serie Fibonacci
 * La serie comienza con 0 y 1, y cada número subsiguiente
 * es la suma de los dos anteriores.S
 *
 * @param int $n Número de términos a generar
 * @return array Serie de Fibonacci
 */
function generarFibonacci($n)
{
    if ($n <= 0)
        return [];      // Caso de error o entrada inválida
    if ($n == 1)
        return [0];     // Si piden solo un término
    if ($n == 2)
        return [0, 1];  // Si piden dos términos

    $serie = [0, 1]; // Iniciamos la serie con los dos primeros números

    // Generamos el resto de la serie
    for ($i = 2; $i < $n; $i++) {
        $serie[$i] = $serie[$i - 1] + $serie[$i - 2];
    }

    return $serie;
}

// =====================================================
// 2. Verificar si un número es primo
// =====================================================
/**
 * Determina si un número dado es primo.
 * Un número primo es aquel mayor que 1 que solo es divisible entre 1 y sí mismo.
 *
 * @param int $num Número a verificar
 * @return bool Verdadero si es primo, falso en caso contrario
 */
function esPrimo($num)
{
    if ($num <= 1)
        return false; // 0 y 1 no son primos

    // Solo necesitamos verificar hasta la raíz cuadrada del número
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0)
            return false;
    }
    return true;
}

// =====================================================
// 3. Determinar si una cadena es palíndromo
// =====================================================
/**
 * Verifica si una palabra o frase es un palíndromo.
 * Un palíndromo es una secuencia que se lee igual al derecho y al revés.
 *
 * @param string $texto Texto a verificar
 * @return bool Verdadero si es palíndromo, falso en caso contrario
 */
function esPalindromo($texto)
{
    // Limpiamos el texto: eliminamos espacios y caracteres especiales
    $textoLimpio = strtolower(preg_replace("/[^a-zA-Z0-9]/", "", $texto));

    // Comparamos el texto con su versión invertida
    return $textoLimpio === strrev($textoLimpio);
}

// =====================================================
// PRUEBAS DE EJECUCIÓN
// =====================================================

echo "=== Serie Fibonacci ===\n";
print_r(generarFibonacci(10));

echo "\n=== Verificación de números primos ===\n";
echo "7 -> " . (esPrimo(7) ? "Es primo" : "No es primo") . "\n";
echo "10 -> " . (esPrimo(10) ? "Es primo" : "No es primo") . "\n";

echo "\n=== Verificación de Palíndromos ===\n";
echo "Anita lava la tina -> " . (esPalindromo("Anita lava la tina") ? "Es palíndromo" : "No es palíndromo") . "\n";
echo "Hola mundo -> " . (esPalindromo("Hola mundo") ? "Es palíndromo" : "No es palíndromo") . "\n";

?>