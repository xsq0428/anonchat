<?php

require_once __DIR__ . '/../models/Bot.php';

$botModel = new BotModel(getDB());
$roomId = (int)$_REQUEST['room_id'];
$botId = $_REQUEST['bot_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $botId === null) {
    $body = getJsonBody();
    $name = trim($body['name'] ?? '');
    $keywords = $body['keywords'] ?? [];
    $action = isset($body['action']) ? (int)$body['action'] : 0;

    if ($name === '' || mb_strlen($name) > 20) {
        jsonResponse(400, '机器人名称需要 1-20 个字符');
    }

    if (!is_array($keywords) || empty($keywords)) {
        jsonResponse(400, '至少需要一个敏感词');
    }

    if (!in_array($action, [0, 1, 2])) {
        jsonResponse(400, '无效的处理方式');
    }

    $keywords = array_filter(array_map('trim', $keywords), fn($k) => $k !== '');
    if (empty($keywords)) {
        jsonResponse(400, '敏感词不能为空');
    }

    $bot = $botModel->create($roomId, $name, $keywords, $action);
    jsonResponse(0, 'ok', $bot);
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT' && $botId !== null) {
    $body = getJsonBody();
    $name = trim($body['name'] ?? '');
    $keywords = $body['keywords'] ?? [];
    $action = isset($body['action']) ? (int)$body['action'] : 0;

    if ($name === '' || mb_strlen($name) > 20) {
        jsonResponse(400, '机器人名称需要 1-20 个字符');
    }

    if (!is_array($keywords) || empty($keywords)) {
        jsonResponse(400, '至少需要一个敏感词');
    }

    if (!in_array($action, [0, 1, 2])) {
        jsonResponse(400, '无效的处理方式');
    }

    $keywords = array_filter(array_map('trim', $keywords), fn($k) => $k !== '');
    $bot = $botModel->update((int)$botId, $roomId, $name, $keywords, $action);
    if (!$bot) {
        jsonResponse(404, '机器人不存在');
    }
    jsonResponse(0, 'ok', $bot);
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && $botId !== null) {
    $ok = $botModel->delete((int)$botId, $roomId);
    if (!$ok) {
        jsonResponse(404, '机器人不存在');
    }
    jsonResponse(0, '已删除');
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $bots = $botModel->getByRoom($roomId);
    jsonResponse(0, 'ok', $bots);
}

jsonResponse(405, 'Method Not Allowed');
