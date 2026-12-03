<?php

require_once(__DIR__ . '/input.php');
loadEnv(__DIR__ . '/.env'); // chmod 600 .env

const PATTERN = "roygbv";

function buildDistanceDictionary(string $pattern = PATTERN): array
{
    $str = $pattern . $pattern;
    $size = strlen($str);
    $distances = [];

    for ($i = 0; $i < $size; $i++) {
        for ($j = $i + 1; $j < $size; $j++) {
            $distances[$str[$i]][$str[$j]] = $j - $i;
        }
    }

    return $distances;
}

function getDistance(string $a, string $b, array $distances): int
{
    return $distances[$a][$b];
}

function solvePart1($day = 2): int
{
    $totalDistance = 0;
    $distances = buildDistanceDictionary();
    $current = PATTERN[0];

    foreach (explode("\n", fetchInput($day)) as $row) {
        $row = trim($row);
        $size = strlen($row);
        if ($row === '') {
            continue;
        }
        for ($i = 0; $i < $size; $i++) {
            $totalDistance += getDistance($current, $row[$i], $distances);
            $current = $row[$i];
        }
    }
    return $totalDistance;
}

function solvePart2(int $day = 2): int
{
    $totalDistance = 0;
    $distances = buildDistanceDictionary();
    $current = PATTERN[0];

    foreach (explode("\n", fetchInput($day)) as $row) {
        $row = trim($row);
        if ($row === '') {
            continue;
        }
        $chars = str_split($row);

        $rDistanceRow = $distances[PATTERN[0]];
        arsort($rDistanceRow);
        $weights = array_flip(array_keys($rDistanceRow));
        usort($chars, fn(string $a, string $b): int => $weights[$a] <=> $weights[$b]);
        $resultStr = implode('', $chars);
    }

    $size = strlen($resultStr);
    for ($i = 0; $i < $size; $i++) {
        $totalDistance += getDistance($current, $resultStr[$i], $distances);
        $current = $resultStr[$i];
    }
    return $totalDistance;
}

echo solvePart1() . PHP_EOL; // 3930
echo solvePart2() . PHP_EOL; // 6433
