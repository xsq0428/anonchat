<?php

require_once __DIR__ . '/middleware/cors.php';
require_once __DIR__ . '/config/database.php';

function jsonResponse(int $code, string $message = 'ok', $data = null): void {
    echo json_encode(['code' => $code, 'message' => $message, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

function getJsonBody(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/');

if ($uri === '' || $uri === '/') {
    jsonResponse(0, 'Anonymous Chat API');
}

$routes = [
    '/api/rooms' => 'api/rooms.php',
    '/api/upload' => 'api/upload.php',
];

foreach ($routes as $path => $file) {
    if ($uri === $path) {
        require __DIR__ . '/' . $file;
        return;
    }
}

if (preg_match('#^/api/rooms/(\d+)/messages$#', $uri, $m)) {
    $_REQUEST['room_id'] = (int)$m[1];
    require __DIR__ . '/api/messages.php';
    return;
}

if (preg_match('#^/api/rooms/(\d+)/bot(?:/(\d+))?$#', $uri, $m)) {
    $_REQUEST['room_id'] = (int)$m[1];
    $_REQUEST['bot_id'] = isset($m[2]) ? (int)$m[2] : null;
    require __DIR__ . '/api/bot.php';
    return;
}

if (preg_match('#^/api/rooms/join$#', $uri)) {
    require __DIR__ . '/api/rooms.php';
    return;
}

if (preg_match('#^/api/rooms/(\d+)$#', $uri, $m)) {
    $_REQUEST['room_id'] = (int)$m[1];
    require __DIR__ . '/api/rooms.php';
    return;
}

jsonResponse(404, 'Not Found');
