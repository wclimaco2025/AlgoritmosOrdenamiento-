<?php
require __DIR__ . '/vendor/autoload.php';

use William\Algoritmosordenamiento\Algoritmos;

$algorithms = new Algoritmos();

// Capture output in variables
ob_start();
$numbers = [64, -34, 25, 12, 22, 11, 90, -34];
$algorithms->mostrarBubbleSort($numbers);
$bubbleResult = ob_get_clean();

ob_start();
$words = ["apple", "banana", "cherry", "peach", "avocado"];
$algorithms->mostrarMergeSort($words);
$mergeResult = ob_get_clean();

ob_start();
$names = ["Charles", "Anne", "Betty", "David", "Ellen"];
$algorithms->mostrarInsertionSort($names);
$insertionResult = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sorting Algorithms</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .algorithm {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        h2 {
            color: #666;
        }
        pre {
            background-color: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>
    <h1>Sorting Algorithms Results</h1>

    <div class="algorithm">
        <h2>Bubble Sort - Numbers in Descending Order</h2>
        <pre><?php echo $bubbleResult; ?></pre>
    </div>

    <div class="algorithm">
        <h2>Merge Sort - Words in Alphabetical Order</h2>
        <pre><?php echo $mergeResult; ?></pre>
    </div>

    <div class="algorithm">
        <h2>Insertion Sort - Names in Alphabetical Order</h2>
        <pre><?php echo $insertionResult; ?></pre>
    </div>
</body>
</html>