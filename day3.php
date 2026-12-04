<?php

require_once(__DIR__ . '/input.php');
loadEnv(__DIR__ . '/.env'); // chmod 600 .env

function countSquaresFrom(int $x, int $y, array $board): int {
    $count  = 0;
    $maxHeight = count($board);
    $maxWidth = strlen($board[$y]);
    for ($offset = 1; $offset < ($maxHeight - $y); $offset++) {
        $xWithOffset = $x + $offset;
        $yWithOffset = $y + $offset;

        if ($xWithOffset >= $maxWidth || $yWithOffset >= $maxHeight) {
            continue;
        }

        if (!isset($board[$yWithOffset][$xWithOffset], $board[$y][$xWithOffset], $board[$yWithOffset][$x])) {
            continue;
        }

        $isDiagonalNode = $board[$yWithOffset][$xWithOffset] === '#';
        $isRightNode = $board[$y][$xWithOffset] === '#';
        $isDownNode = $board[$yWithOffset][$x] === '#';

        if ($isDiagonalNode && $isRightNode && $isDownNode) {
            $count++;
        }
    }

    return $count;
}

function solvePart1(array $board): int
{
    $totalSquaresAmount = 0;
    foreach ($board as $y => $row) {
        if (trim($row) === '') {
            continue;
        }

        $size = strlen($row);
        for ($x = 0; $x < $size; $x++) {
            if ($row[$x] === "#") {
                $totalSquaresAmount += countSquaresFrom($x, $y, $board);
            }
        }
    }
    return $totalSquaresAmount;
}

function solvePart2(array $board): int
{
    return 0;
}

if (realpath($argv[0] ?? '') === __FILE__) {
    echo solvePart1(fetchLines(3)) . PHP_EOL;
    // echo solvePart2(fetchLines(3)) . PHP_EOL;
}
