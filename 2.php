<?php

function mergeSortPalabras($palabras) {
    /**
     * Implementa el algoritmo Merge Sort para ordenar palabras alfabéticamente.
     */
    
    function merge($izquierda, $derecha) {
        /**
         * Función auxiliar para combinar dos arrays ordenados
         */
        $resultado = [];
        $i = $j = 0;
        
        // Comparar elementos de ambos arrays y agregar el menor
        while ($i < count($izquierda) && $j < count($derecha)) {
            // Comparación alfabética (case-insensitive)
            if (strtolower($izquierda[$i]) <= strtolower($derecha[$j])) {
                $resultado[] = $izquierda[$i];
                $i++;
            } else {
                $resultado[] = $derecha[$j];
                $j++;
            }
        }
        
        // Agregar elementos restantes
        while ($i < count($izquierda)) {
            $resultado[] = $izquierda[$i];
            $i++;
        }
        
        while ($j < count($derecha)) {
            $resultado[] = $derecha[$j];
            $j++;
        }
        
        return $resultado;
    }
    
    function mergeSortRecursivo($lista) {
        /**
         * Función recursiva principal del Merge Sort
         */
        // Caso base: lista con 0 o 1 elemento ya está ordenada
        if (count($lista) <= 1) {
            return $lista;
        }
        
        // Dividir la lista en dos mitades
        $medio = intval(count($lista) / 2);
        $izquierda = array_slice($lista, 0, $medio);
        $derecha = array_slice($lista, $medio);
        
        echo "Dividiendo: [" . implode(", ", $lista) . "] -> [" . 
             implode(", ", $izquierda) . "] | [" . implode(", ", $derecha) . "]\n";
        
        // Llamadas recursivas
        $izquierdaOrdenada = mergeSortRecursivo($izquierda);
        $derechaOrdenada = mergeSortRecursivo($derecha);
        
        // Combinar las dos mitades ordenadas
        $resultado = merge($izquierdaOrdenada, $derechaOrdenada);
        echo "Combinando: [" . implode(", ", $izquierdaOrdenada) . "] + [" . 
             implode(", ", $derechaOrdenada) . "] = [" . implode(", ", $resultado) . "]\n";
        
        return $resultado;
    }
    
    // Ejecutar el algoritmo
    echo "=== MERGE SORT - ORDENAMIENTO ALFABÉTICO DE PALABRAS ===\n";
    echo "Lista original: [" . implode(", ", $palabras) . "]\n";
    echo "\nProceso de división y combinación:\n";
    
    $palabrasOrdenadas = mergeSortRecursivo($palabras);
    
    echo "\nLista final ordenada alfabéticamente: [" . implode(", ", $palabrasOrdenadas) . "]\n";
    return $palabrasOrdenadas;
}

function mostrarSeparador() {
    echo "\n" . str_repeat("=", 70) . "\n\n";
}

// Casos de prueba
echo "CASO 1: Frutas\n";
$frutas = ["manzana", "banana", "cereza", "durazno", "uva", "kiwi", "naranja"];
$resultado1 = mergeSortPalabras($frutas);
mostrarSeparador();

echo "CASO 2: Nombres de personas\n";
$nombres = ["Carlos", "Ana", "Luis", "María", "Pedro", "Sofia", "Diego"];
$resultado2 = mergeSortPalabras($nombres);
mostrarSeparador();

echo "CASO 3: Palabras mixtas (mayúsculas/minúsculas)\n";
$palabrasMixtas = ["Python", "java", "JavaScript", "C++", "html", "CSS", "React"];
$resultado3 = mergeSortPalabras($palabrasMixtas);
mostrarSeparador();

echo "CASO 4: Lista pequeña\n";
$animales = ["gato", "perro", "ave"];
$resultado4 = mergeSortPalabras($animales);
mostrarSeparador();

echo "CASO 5: Con palabras duplicadas\n";
$colores = ["rojo", "azul", "verde", "rojo", "amarillo", "azul", "negro"];
$resultado5 = mergeSortPalabras($colores);
mostrarSeparador();

echo "CASO 6: Palabras con acentos\n";
$paises = ["México", "España", "Perú", "Argentina", "Colombia", "Chile"];
$resultado6 = mergeSortPalabras($paises);

?>