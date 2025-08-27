<?php

function insertionSortNombres($nombres) {
    /**
     * Implementa el algoritmo Insertion Sort para ordenar nombres alfabéticamente.
     */
    
    // Crear una copia para no modificar el array original
    $listaNombres = $nombres;
    $n = count($listaNombres);
    
    echo "=== INSERTION SORT - ORDENAMIENTO ALFABÉTICO DE NOMBRES ===\n";
    echo "Lista original: [" . implode(", ", $nombres) . "]\n";
    echo "\nProceso paso a paso:\n";
    
    // Insertion Sort
    for ($i = 1; $i < $n; $i++) {
        // El elemento actual que queremos insertar en su posición correcta
        $elementoActual = $listaNombres[$i];
        
        // Posición donde comenzamos a buscar hacia atrás
        $j = $i - 1;
        
        echo "\nPaso $i: Insertando '$elementoActual'\n";
        echo "Parte ordenada: [" . implode(", ", array_slice($listaNombres, 0, $i)) . "]\n";
        echo "Elemento a insertar: $elementoActual\n";
        
        // Mover elementos hacia la derecha hasta encontrar la posición correcta
        // Comparación alfabética (case-insensitive)
        while ($j >= 0 && strtolower($listaNombres[$j]) > strtolower($elementoActual)) {
            echo "  Moviendo '{$listaNombres[$j]}' hacia la derecha\n";
            $listaNombres[$j + 1] = $listaNombres[$j];
            $j--;
        }
        
        // Insertar el elemento en su posición correcta
        $listaNombres[$j + 1] = $elementoActual;
        
        echo "  Resultado después del paso $i: [" . implode(", ", $listaNombres) . "]\n";
    }
    
    echo "\nLista final ordenada alfabéticamente: [" . implode(", ", $listaNombres) . "]\n";
    return $listaNombres;
}

function insertionSortConEstadisticas($nombres) {
    /**
     * Versión con estadísticas adicionales del algoritmo
     */
    $listaNombres = $nombres;
    $n = count($listaNombres);
    $comparaciones = 0;
    $intercambios = 0;
    
    echo "\n=== INSERTION SORT CON ESTADÍSTICAS ===\n";
    echo "Lista original: [" . implode(", ", $nombres) . "]\n";
    
    for ($i = 1; $i < $n; $i++) {
        $elementoActual = $listaNombres[$i];
        $j = $i - 1;
        
        // Contar comparaciones e intercambios
        while ($j >= 0 && strtolower($listaNombres[$j]) > strtolower($elementoActual)) {
            $comparaciones++;
            $listaNombres[$j + 1] = $listaNombres[$j];
            $intercambios++;
            $j--;
        }
        
        // Siempre hay una comparación adicional (la que termina el while)
        if ($j >= 0) {
            $comparaciones++;
        }
        
        $listaNombres[$j + 1] = $elementoActual;
    }
    
    echo "Lista ordenada: [" . implode(", ", $listaNombres) . "]\n";
    echo "Estadísticas:\n";
    echo "  - Total de comparaciones: $comparaciones\n";
    echo "  - Total de intercambios: $intercambios\n";
    echo "  - Elementos procesados: $n\n";
    
    return $listaNombres;
}

function analizarComplejidad($tamano) {
    /**
     * Función para analizar la complejidad del algoritmo con diferentes tamaños
     */
    echo "=== ANÁLISIS DE COMPLEJIDAD ===\n";
    
    // Generar array de nombres aleatorios
    $nombres = [];
    for ($i = 0; $i < $tamano; $i++) {
        $nombres[] = "Nombre" . rand(1, 1000);
    }
    
    $inicio = microtime(true);
    insertionSortConEstadisticas($nombres);
    $fin = microtime(true);
    
    $tiempoEjecucion = ($fin - $inicio) * 1000; // en milisegundos
    echo "Tiempo de ejecución: " . number_format($tiempoEjecucion, 4) . " ms\n";
}

function mostrarSeparador() {
    echo "\n" . str_repeat("=", 70) . "\n\n";
}

// Casos de prueba
echo "CASO 1: Nombres comunes\n";
$nombres1 = ["María", "Carlos", "Ana", "Luis", "Pedro", "Sofia", "Diego", "Carmen"];
$resultado1 = insertionSortNombres($nombres1);
mostrarSeparador();

echo "CASO 2: Nombres con mayúsculas/minúsculas\n";
$nombres2 = ["juan", "MARIA", "Pedro", "ana", "LUIS", "sofia"];
$resultado2 = insertionSortNombres($nombres2);
mostrarSeparador();

echo "CASO 3: Lista pequeña\n";
$nombres3 = ["Zoe", "Ana", "Luis", "Carlos"];
$resultado3 = insertionSortNombres($nombres3);
mostrarSeparador();

echo "CASO 4: Análisis con estadísticas\n";
$nombres4 = ["Roberto", "Elena", "Miguel", "Laura", "David", "Patricia"];
$resultado4 = insertionSortConEstadisticas($nombres4);
mostrarSeparador();

echo "CASO 5: Lista ya ordenada\n";
$nombres5 = ["Ana", "Carlos", "Diego", "María", "Pedro"];
$resultado5 = insertionSortNombres($nombres5);
mostrarSeparador();

echo "CASO 6: Nombres con acentos y ñ\n";
$nombres6 = ["José", "Ángela", "Niño", "Zoé", "Andrés", "Ñoño"];
$resultado6 = insertionSortNombres($nombres6);
mostrarSeparador();

// Análisis de rendimiento
echo "CASO 7: Análisis de rendimiento\n";
analizarComplejidad(20);

?>