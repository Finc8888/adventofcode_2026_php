<?php

function loadEnv(string $path): void
{
    if (!is_file($path)) {
        return;
    }
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }
        [$name, $value] = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value, " \t\"'");
        putenv("$name=$value");
        $_ENV[$name] = $value;
    }
}

function fetchInput($day) {
    $session = getenv('AOC_SESSION');
    $cacheFile = __DIR__ . "/inputs/day$day.txt";
    if (is_file($cacheFile)) {
        return file_get_contents($cacheFile);
    }
    $opts = [
      'http' => [
        'method' => "GET",
        // Use CRLF \r\n to separate multiple headers
        'header' => "Accept-language: en\r\n" .
                    "Cookie: session=$session\r\n",
      ]
    ];

    $context = stream_context_create($opts);
    $fp = fopen("https://adventofcode.com/2026/day/$day/input", 'r', false, $context);
    if ($fp === false) {
        throw new RuntimeException("Error of the fetching the input for day $day");
    }
    $input = stream_get_contents($fp);
    file_put_contents($cacheFile, $input);
    fclose($fp);
    return $input;
}

function fetchLines($day): array
{
    return explode("\n", fetchInput($day));
}
