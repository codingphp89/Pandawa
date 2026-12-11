<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$dbFile = __DIR__ . '/db.json';
$action = $_GET['action'] ?? 'load';

if ($action === 'save') {
    $rawInput = file_get_contents('php://input');
    $decoded = json_decode($rawInput, true);

    if (is_array($decoded) && isset($decoded['users'])) {
        $decoded['updatedAt'] = round(microtime(true) * 1000);
        file_put_contents($dbFile, json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
        echo json_encode([
            'ok' => true,
            'updatedAt' => $decoded['updatedAt']
        ]);
    } else {
        http_response_code(400);
        echo json_encode(['ok' => false, 'message' => 'Data JSON tidak valid']);
    }
    exit;
}

// Default: action=load
if (file_exists($dbFile)) {
    readfile($dbFile);
} else {
    echo json_encode([
        'app' => 'Pandawa Delivery - Aplikasi Driver',
        'schema' => 'pandawa_json_db_v1',
        'updatedAt' => 0,
        'users' => []
    ]);
}
