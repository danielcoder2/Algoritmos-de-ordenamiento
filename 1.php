<?php

function bubbleSortDescendente($lista) {
    /**
     * Implementa el algoritmo Bubble Sort para ordenar una lista en orden descendente.
     * Maneja duplicados y valores negativos.
     */
    
    // Crear una copia del array para no modificar el original
    $numeros = $lista;
    $n = count($numeros);
    
    echo "=== BUBBLE SORT - ORDENAMIENTO DESCENDENTE ===\n";
    echo "Lista original: [" . implode(", ", $lista) . "]\n";
    
    // Bubble Sort - comparaciones e intercambios
    for ($i = 0; $i < $n; $i++) {
        // Flag para optimización - detectar si ya está ordenado
        $intercambioRealizado = false;
        
        // Últimos $i elementos ya están en su posición correcta
        for ($j = 0; $j < $n - $i - 1; $j++) {
            // Para orden descendente: intercambiar si el elemento actual es menor que el siguiente
            if ($numeros[$j] < $numeros[$j + 1]) {
                // Intercambiar elementos
                $temp = $numeros[$j];
                $numeros[$j] = $numeros[$j + 1];
                $numeros[$j + 1] = $temp;
                $intercambioRealizado = true;
            }
        }
        
        // Si no se realizó ningún intercambio, la lista ya está ordenada
        if (!$intercambioRealizado) {
            echo "Lista ordenada en la iteración " . ($i + 1) . "\n";
            break;
        }
        
        echo "Iteración " . ($i + 1) . ": [" . implode(", ", $numeros) . "]\n";
    }
    
    echo "Lista final ordenada (descendente): [" . implode(", ", $numeros) . "]\n";
    return $numeros;
}

function mostrarSeparador() {
    echo "\n" . str_repeat("=", 60) . "\n\n";
}

// Casos de prueba
echo "CASO 1: Números mixtos con duplicados\n";
$lista1 = [64, 34, 25, 12, 22, 11, 90, -5, -12, 22, 64];
$resultado1 = bubbleSortDescendente($lista1);
mostrarSeparador();

echo "CASO 2: Solo números negativos\n";
$lista2 = [-1, -45, -23, -8, -12, -3];
$resultado2 = bubbleSortDescendente($lista2);
mostrarSeparador();

echo "CASO 3: Lista con muchos duplicados\n";
$lista3 = [5, 5, 3, 3, 8, 8, 1, 1];
$resultado3 = bubbleSortDescendente($lista3);
mostrarSeparador();

echo "CASO 4: Lista ya ordenada descendentemente\n";
$lista4 = [10, 8, 6, 4, 2];
$resultado4 = bubbleSortDescendente($lista4);
mostrarSeparador();

echo "CASO 5: Lista con un solo elemento\n";
$lista5 = [42];
$resultado5 = bubbleSortDescendente($lista5);
mostrarSeparador();

echo "CASO 6: Lista con números decimales\n";
$lista6 = [3.14, 2.71, 1.41, 4.2, -1.5, 0];
$resultado6 = bubbleSortDescendente($lista6);

?>