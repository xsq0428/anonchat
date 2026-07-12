<?php

require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../models/Bot.php';

$messageModel = new MessageModel(getDB());
$botModel = new BotModel(getDB());
$roomId = (int)$_REQUEST['room_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = getJsonBody();
    $nickname = trim($body['nickname'] ?? '');
    $content = trim($body['content'] ?? '');
    $type = (int)($body['type'] ?? 0);
    $replyTo = isset($body['reply_to']) ? (int)$body['reply_to'] : null;

    if ($nickname === '' || mb_strlen($nickname) > 20) {
        jsonResponse(400, '昵称需要 1-20 个字符');
    }

    if ($type === 0 && $content === '') {
        jsonResponse(400, '消息内容不能为空');
    }

    if (mb_strlen($content) > 5000) {
        jsonResponse(400, '消息内容过长');
    }

    session_start();
    $sessionId = session_id();

    $muteRemaining = $botModel->isMuted($sessionId, $roomId);
    if ($muteRemaining !== null) {
        if ($muteRemaining === -1) {
            jsonResponse(403, '你已被永久禁言');
        }
        $minutes = ceil($muteRemaining / 60);
        jsonResponse(403, sprintf('你已被禁言，剩余 %d 分钟', $minutes));
    }

    $matchedBot = $botModel->checkKeywords($roomId, $content);

    if ($matchedBot !== null) {
        $action = $matchedBot['action'];

        if ($action === 2) {
            $hitKeyword = '';
            foreach ($matchedBot['keywords'] as $kw) {
                if ($kw !== '' && mb_strpos($content, $kw) !== false) {
                    $hitKeyword = $kw;
                    break;
                }
            }
            jsonResponse(400, 'bot_blocked', [
                'bot_name' => $matchedBot['name'],
                'keyword' => $hitKeyword,
            ]);
        }

        if ($action === 1) {
            $stmt = getDB()->prepare(
                'INSERT INTO messages (room_id, nickname, session_id, content, type, filtered, created_at) VALUES (?, ?, ?, ?, ?, 1, NOW())'
            );
            $stmt->execute([$roomId, $nickname, $sessionId, $content, $type]);
            $msgId = (int)getDB()->lastInsertId();
            jsonResponse(0, 'ok', [
                'id' => $msgId,
                'room_id' => $roomId,
                'nickname' => $nickname,
                'content' => '当前消息违规，已进行屏蔽',
                'image_url' => null,
                'type' => $type,
                'filtered' => 1,
                'reply_to' => $replyTo,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        if ($action === 0) {
            $message = $messageModel->send($roomId, $nickname, $sessionId, $content, $type, $replyTo);
            $botModel->muteSession($sessionId, $roomId);
            jsonResponse(0, 'ok', $message);
        }
    }

    $message = $messageModel->send($roomId, $nickname, $sessionId, $content, $type, $replyTo);
    jsonResponse(0, 'ok', $message);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $afterId = isset($_GET['after_id']) ? (int)$_GET['after_id'] : null;
    $beforeId = isset($_GET['before_id']) ? (int)$_GET['before_id'] : null;
    $limit = min(100, max(1, (int)($_GET['limit'] ?? 50)));

    $result = $messageModel->getMessages($roomId, $afterId, $beforeId, $limit);
    jsonResponse(0, 'ok', $result);
}

jsonResponse(405, 'Method Not Allowed');
