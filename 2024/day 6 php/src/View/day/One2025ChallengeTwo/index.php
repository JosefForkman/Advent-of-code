<?php

declare(strict_types=1);

namespace Adventofcode\Day2025\View\day\One2025ChallengeTwo;

$exampleFilePath = __DIR__ . '/example.txt';
$inputFilePath = __DIR__ . '/input.txt';
$lines = [];
$startingPosition = 50;
$password = 0;


if (!file_exists($inputFilePath)) {
    die("File not found: $inputFilePath");
}

foreach (file($inputFilePath) as $line) {
    $lines[] = trim($line);
}

$lines = array_map(function ($line) {
    $patternNumber = '/[a-z]/i';
    $patternLaters = '/[0-9]/i';

    $letter = preg_split($patternLaters, $line, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
    $number = preg_split($patternNumber, $line, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

    if (!$letter || !$number) {
        return null;
    }


    if ($letter[0] == "L") {
        return (int)-$number[0];
    }
    return (int)$number[0];
}, $lines);

array_reduce($lines, function ($carry, $line) use (&$password) {
    echo "carry: $carry" . "<br>";

    for ($i = 0; $i < $carry; $i += 100) {
        $password += 1;
    }
    for ($i = $carry; $i >= 0; $i -= 100) {
        $password += 1;
    }

    return $carry += $line % 100;
}, $startingPosition);

//foreach ($lines as $move) {
//    $startingPosition += $move % 100;
//
//    // Normalize the starting position to be within 0-99
//    while ($startingPosition < 0 || $startingPosition >= 100) {
//        $startingPosition = ($startingPosition + 100) % 100;
//    }
//
//
//
////    echo "The dial is rotated $move to point at $startingPosition" . "<br>";
//
//    // Check if the starting position is 0
//    if ($startingPosition == 0) {
//        $password += 1;
//    }
//}


echo "<pre>";
print_r($password);
echo "</pre>";
