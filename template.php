<?php

require_once(__DIR__ . '/input.php');
loadEnv(__DIR__ . '/.env'); // chmod 600 .env

function solvePart1(array $lines): int
{
    foreach ($lines as $row) {
        if (trim($row) === '') {
            continue;
        }

        break;
    }
    return 0;
}

function solvePart2(array $lines): int
{
    return 0;
}

if (realpath($argv[0] ?? '') === __FILE__) {
    echo solvePart1(fetchLines(4)) . PHP_EOL;
    // echo solvePart2(fetchLines(4)) . PHP_EOL;
}
