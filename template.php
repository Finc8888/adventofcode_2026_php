<?php

require_once(__DIR__ . '/input.php');
loadEnv(__DIR__ . '/.env'); // chmod 600 .env

function solvePart1($day = 3)
{
    foreach (explode("\n", fetchInput($day)) as $row) {
        if (trim($row) === '') {
            continue;
        }
        echo $row;
    }
    return 0;
}

function solvePart2($day = 3)
{
    foreach (explode("\n", fetchInput($day)) as $row) {
        if (trim($row) === '') {
            continue;
        }
        echo $row;
    }
    return 0;
}

echo solvePart1() . PHP_EOL;
echo solvePart2() . PHP_EOL;
