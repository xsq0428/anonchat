<?php

class MessageModel {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function send(int $roomId, string $nickname, string $sessionId, string $content, int $type, ?int $replyTo = null): array {
        $stmt = $this->db->prepare(
            'INSERT INTO messages (room_id, nickname, session_id, content, type, reply_to, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())'
        );
        $stmt->execute([$roomId, $nickname, $sessionId, $content, $type, $replyTo]);
        $id = (int)$this->db->lastInsertId();
        return $this->findById($id);
    }

    public function sendImage(int $roomId, string $nickname, string $sessionId, string $imageUrl): array {
        $stmt = $this->db->prepare(
            'INSERT INTO messages (room_id, nickname, session_id, content, image_url, type, created_at) VALUES (?, ?, ?, ?, ?, 1, NOW())'
        );
        $stmt->execute([$roomId, $nickname, $sessionId, '', $imageUrl]);
        $id = (int)$this->db->lastInsertId();
        return $this->findById($id);
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT id, room_id, nickname, session_id, content, image_url, type, filtered, reply_to, created_at FROM messages WHERE id = ?');
        $stmt->execute([$id]);
        $msg = $stmt->fetch();
        return $msg ?: null;
    }

    public function getMessages(int $roomId, ?int $afterId = null, ?int $beforeId = null, int $limit = 50): array {
        if ($afterId !== null) {
            $stmt = $this->db->prepare(
                'SELECT id, room_id, nickname, content, image_url, type, filtered, reply_to, created_at FROM messages WHERE room_id = ? AND id > ? ORDER BY id ASC LIMIT ?'
            );
            $stmt->execute([$roomId, $afterId, $limit]);
        } elseif ($beforeId !== null) {
            $stmt = $this->db->prepare(
                'SELECT id, room_id, nickname, content, image_url, type, filtered, reply_to, created_at FROM messages WHERE room_id = ? AND id < ? ORDER BY id DESC LIMIT ?'
            );
            $stmt->execute([$roomId, $beforeId, $limit]);
            $list = $stmt->fetchAll();
            $list = array_reverse($list);
            $hasMore = count($list) >= $limit;
            return ['list' => $list, 'has_more' => $hasMore];
        } else {
            $stmt = $this->db->prepare(
                'SELECT id, room_id, nickname, content, image_url, type, filtered, reply_to, created_at FROM messages WHERE room_id = ? ORDER BY id DESC LIMIT ?'
            );
            $stmt->execute([$roomId, $limit]);
            $list = $stmt->fetchAll();
            $list = array_reverse($list);
            $hasMore = count($list) >= $limit;
            return ['list' => $list, 'has_more' => $hasMore];
        }

        $list = $stmt->fetchAll();
        $hasMore = count($list) >= $limit;
        return ['list' => $list, 'has_more' => $hasMore];
    }
}
