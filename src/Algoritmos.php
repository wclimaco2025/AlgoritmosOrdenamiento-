<?php

namespace William\Algoritmosordenamiento;

class Algoritmos {
    // Bubble Sort - orden descendente para números
    public function bubbleSort(array $numbers): array {
        $n = count($numbers);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                if ($numbers[$j] < $numbers[$j + 1]) {
                    // Intercambio para orden descendente
                    $temp = $numbers[$j];
                    $numbers[$j] = $numbers[$j + 1];
                    $numbers[$j + 1] = $temp;
                }
            }
        }
        return $numbers;
    }

    // Merge Sort - orden alfabético para palabras
    public function mergeSort(array $words): array {
        if (count($words) <= 1) {
            return $words;
        }

        $mid = floor(count($words) / 2);
        $left = array_slice($words, 0, $mid);
        $right = array_slice($words, $mid);

        $left = $this->mergeSort($left);
        $right = $this->mergeSort($right);

        return $this->merge($left, $right);
    }

    private function merge(array $left, array $right): array {
        $result = [];
        $leftIndex = 0;
        $rightIndex = 0;

        while ($leftIndex < count($left) && $rightIndex < count($right)) {
            if ($left[$leftIndex] <= $right[$rightIndex]) {
                $result[] = $left[$leftIndex];
                $leftIndex++;
            } else {
                $result[] = $right[$rightIndex];
                $rightIndex++;
            }
        }

        return array_merge($result, array_slice($left, $leftIndex), array_slice($right, $rightIndex));
    }

    // Insertion Sort - orden alfabético para nombres
    public function insertionSort(array $names): array {
        $n = count($names);
        for ($i = 1; $i < $n; $i++) {
            $key = $names[$i];
            $j = $i - 1;
            
            while ($j >= 0 && strcmp($names[$j], $key) > 0) {
                $names[$j + 1] = $names[$j];
                $j--;
            }
            $names[$j + 1] = $key;
        }
        return $names;
    }

    // Métodos para mostrar resultados
    public function mostrarBubbleSort(array $numeros): void {
        echo "Lista original: " . implode(", ", $numeros) . "\n";
        $resultado = $this->bubbleSort($numeros);
        echo "Lista ordenada descendente: " . implode(", ", $resultado) . "\n";
    }

    public function mostrarMergeSort(array $palabras): void {
        echo "Lista original: " . implode(", ", $palabras) . "\n";
        $resultado = $this->mergeSort($palabras);
        echo "Lista ordenada alfabéticamente: " . implode(", ", $resultado) . "\n";
    }

    public function mostrarInsertionSort(array $nombres): void {
        echo "Lista original: " . implode(", ", $nombres) . "\n";
        $resultado = $this->insertionSort($nombres);
        echo "Lista ordenada alfabéticamente: " . implode(", ", $resultado) . "\n";
    }
}

?>