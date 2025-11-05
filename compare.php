<?php
header('Content-Type: application/json; charset=utf-8');

$query = isset($_GET['query']) ? trim(strtolower($_GET['query'])) : '';

$path = __DIR__ . '/mock-data.json';
if (!file_exists($path)) {
    http_response_code(500);
    echo json_encode(["error" => "mock-data.json file not found"]);
    exit;
}

$json = file_get_contents($path);
$data = json_decode($json, true);
if ($data === null) {
    http_response_code(500);
    echo json_encode(["error" => "Invalid JSON in mock-data.json"]);
    exit;
}

if ($query === '') {
    // return all
    $results = $data;
} else {
    $results = array_filter($data, function($item) use ($query) {
        return strpos(strtolower($item['name']), $query) !== false
            || strpos(strtolower($item['store']), $query) !== false;
    });
    $results = array_values($results);
}

echo json_encode($results);
