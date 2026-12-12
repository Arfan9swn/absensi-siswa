<?php

declare(strict_types=1);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1:8000/login');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$content = curl_exec($ch);
curl_close($ch);

$start = strpos($content, 'data-page=');
if ($start !== false) {
    $start = strpos($content, '{', $start);
    $end = strpos($content, '</script>', $start);
    $json = substr($content, $start, $end - $start);
    $data = json_decode($json, true);
    echo 'Component: ' . $data['component'] . PHP_EOL;
    echo 'URL: ' . $data['url'] . PHP_EOL;
    echo 'Has errors: ' . (isset($data['errors']) ? 'YES' : 'NO') . PHP_EOL;
    echo 'Has auth: ' . (isset($data['auth']) ? 'YES' : 'NO') . PHP_EOL;
} else {
    echo 'No data-page found' . PHP_EOL;
}