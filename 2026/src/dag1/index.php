<?php

declare(strict_types=1);

namespace Josef\Year2026\Dag1;

$fileName = __DIR__ . '/exampel.txt';

if (!file_exists($fileName)) {
    throw new \RuntimeException('Input file not found: ' . $fileName);
}

$input = file_get_contents($fileName);

$parsed =  explode("\n", trim($input));

 array_multisort(
    $parsed,
    SORT_DESC,
    SORT_NUMERIC,
    $parsed
);

?>

<pre>

<?php foreach ($parsed as $line) {
    echo htmlspecialchars($line) . "\n";
} ?>
</pre>