<?php

require_once __DIR__ . '/../models/Message.php';

$roomId = (int)($_POST['room_id'] ?? 0);
$nickname = trim($_POST['nickname'] ?? '');

if ($roomId <= 0) {
    jsonResponse(400, '房间 ID 无效');
}

if ($nickname === '' || mb_strlen($nickname) > 20) {
    jsonResponse(400, '昵称需要 1-20 个字符');
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    jsonResponse(400, '文件上传失败');
}

$file = $_FILES['file'];
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($mimeType, $allowedTypes)) {
    jsonResponse(400, '仅支持 jpg/png/gif/webp 格式图片');
}

if ($file['size'] > 5 * 1024 * 1024) {
    jsonResponse(400, '图片不能超过 5MB');
}

$dateDir = date('Ymd');
$uploadDir = __DIR__ . '/../uploads/' . $dateDir;
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$ext = match($mimeType) {
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/gif' => 'gif',
    'image/webp' => 'webp',
};
$filename = bin2hex(random_bytes(16)) . '.' . $ext;
$destPath = $uploadDir . '/' . $filename;

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    jsonResponse(500, '文件保存失败');
}

$imageUrl = '/uploads/' . $dateDir . '/' . $filename;
$messageModel = new MessageModel(getDB());
session_start();
$message = $messageModel->sendImage($roomId, $nickname, session_id(), $imageUrl);

jsonResponse(0, 'ok', $message);
