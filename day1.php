<?php
require_once(__DIR__ . '/input.php');
loadEnv(__DIR__ . '/.env'); // chmod 600 .env

function solvePart1($day = 1) {
    $mostUsedIds = [];
    $firstID = ['id' => 0, 'amount' => 0] ;
    $secondID = ['id' => 0, 'amount' => 0];
    $thirdID = ['id' => 0, 'amount' => 0];
    foreach (explode("\n", fetchInput($day)) as $id) {
        $key = (int)$id;
        $value = isset($mostUsedIds[$key]) ? $mostUsedIds[$key] + 1 : 1;
        if ($value > $firstID['amount']) {
             $firstID['id'] = (int)$id;
             $firstID['amount'] = $value;
        } elseif ($value > $secondID['amount']) {
            $secondID['id'] = (int)$id;
            $secondID['amount'] = $value;
        } elseif ($value > $thirdID['amount']) {
            $thirdID['id'] = (int)$id;
            $thirdID['amount'] = $value;
        }
        $mostUsedIds[$key] = $value;
    }
    return $firstID['id'] * $secondID['id'] * $thirdID['id']; // 129518750
}

function solvePart2($day = 1) {
    $mostUsedIds = [];
    foreach (explode("\n", fetchInput($day)) as $id) {
        if (trim($id) === '') {
            continue;
        }
        $key = (int)$id;
        $value = isset($mostUsedIds[$key]) ? $mostUsedIds[$key] + 1 : 1;
        $mostUsedIds[$key] = $value;
    }
    asort($mostUsedIds);
    $sortedIds = array_keys($mostUsedIds);
    return $sortedIds[0] * $sortedIds[1] * $sortedIds[2]; // 129518750
}
echo solvePart1() . PHP_EOL;
echo solvePart2() . PHP_EOL;
