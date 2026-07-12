<?php

require_once __DIR__ . '/../models/Room.php';

$roomModel = new RoomModel(getDB());

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_REQUEST['room_id'])) {
    $body = getJsonBody();
    $name = trim($body['name'] ?? '');
    $isPublic = isset($body['is_public']) ? (int)$body['is_public'] : 0;

    if ($name === '' || mb_strlen($name) > 50) {
        jsonResponse(400, '房间名称需要 1-50 个字符');
    }

    session_start();
    $sessionId = session_id();
    $room = $roomModel->create($name, $isPublic, $sessionId);
    jsonResponse(0, 'ok', $room);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_REQUEST['room_id'])) {
    $page = max(1, (int)($_GET['page'] ?? 1));
    $perPage = min(100, max(1, (int)($_GET['per_page'] ?? 20)));
    $result = $roomModel->getPublicRooms($page, $perPage);
    jsonResponse(0, 'ok', $result);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && str_contains($_SERVER['REQUEST_URI'], '/join')) {
    $body = getJsonBody();
    $code = trim($body['code'] ?? '');

    if ($code === '' || strlen($code) !== 6) {
        jsonResponse(400, '邀请码格式错误');
    }

    $room = $roomModel->findByCode($code);
    if (!$room) {
        jsonResponse(404, '房间不存在');
    }

    jsonResponse(0, 'ok', $room);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_REQUEST['room_id'])) {
    $room = $roomModel->findById((int)$_REQUEST['room_id']);
    if (!$room) {
        jsonResponse(404, '房间不存在');
    }
    $room['member_count'] = $roomModel->getMemberCount((int)$_REQUEST['room_id']);
    jsonResponse(0, 'ok', $room);
}

jsonResponse(405, 'Method Not Allowed');
