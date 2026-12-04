<?php

require_once(__DIR__ . '/../day3.php');

// Examples from problems/day3.md
$cases = [
    'corners of 5x5' => [1, "#...#\n.....\n.....\n.....\n#...#"],
    'offset corners' => [1, ".#..#\n.....\n.....\n.#..#\n....."],
    'small 2x2 block' => [1, ".....\n.....\n.##..\n.##..\n....."],
    'hidden in dense map' => [1, "#.###\n.##.#\n##.##\n.#.#.\n.##.#"],
    'outer and inner' => [2, "#..#\n.##.\n.##.\n#..#"],
    'overlapping squares' => [2, "#...#\n.....\n..#.#\n.....\n#.#.#"],
    'two in 7x7' => [2, "#...#..\n.......\n..#...#\n.......\n#...#..\n.......\n..#...#"],
    'two sizes in 5x5' => [2, ".##..\n.##.#\n.....\n#.##.\n..##."],
    'four small one large' => [5, "#.#.#\n.....\n#.#.#\n.....\n#.#.#"],
    'dense 5x5' => [30, "#####\n#####\n#####\n#####\n#####"],
];

$failures = 0;
foreach ($cases as $label => [$expected, $map]) {
    $got = solvePart1(explode("\n", $map));
    if ($got === $expected) {
        echo "PASS  $label\n";
    } else {
        $failures++;
        echo "FAIL  $label: expected $expected, got $got\n$map\n";
    }
}

echo $failures === 0
    ? 'All ' . count($cases) . " examples passed\n"
    : "$failures of " . count($cases) . " examples failed\n";
exit($failures === 0 ? 0 : 1);
