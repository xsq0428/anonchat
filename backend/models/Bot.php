<?php

class BotModel {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function create(int $roomId, string $name, array $keywords, int $action): array {
        $stmt = $this->db->prepare(
            'INSERT INTO bots (room_id, name, keywords, action, created_at) VALUES (?, ?, ?, ?, NOW())'
        );
        $stmt->execute([$roomId, $name, json_encode($keywords, JSON_UNESCAPED_UNICODE), $action]);
        $id = (int)$this->db->lastInsertId();
        return $this->findById($id);
    }

    public function update(int $botId, int $roomId, string $name, array $keywords, int $action): ?array {
        $stmt = $this->db->prepare(
            'UPDATE bots SET name = ?, keywords = ?, action = ? WHERE id = ? AND room_id = ?'
        );
        $stmt->execute([$name, json_encode($keywords, JSON_UNESCAPED_UNICODE), $action, $botId, $roomId]);
        return $this->findById($botId);
    }

    public function delete(int $botId, int $roomId): bool {
        $stmt = $this->db->prepare('DELETE FROM bots WHERE id = ? AND room_id = ?');
        $stmt->execute([$botId, $roomId]);
        return $stmt->rowCount() > 0;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT id, room_id, name, keywords, action, created_at FROM bots WHERE id = ?');
        $stmt->execute([$id]);
        $bot = $stmt->fetch();
        if ($bot) {
            $bot['keywords'] = json_decode($bot['keywords'], true) ?: [];
            $bot['action'] = (int)$bot['action'];
        }
        return $bot ?: null;
    }

    public function getByRoom(int $roomId): array {
        $stmt = $this->db->prepare('SELECT id, room_id, name, keywords, action, created_at FROM bots WHERE room_id = ? ORDER BY id ASC');
        $stmt->execute([$roomId]);
        $bots = $stmt->fetchAll();
        foreach ($bots as &$bot) {
            $bot['keywords'] = json_decode($bot['keywords'], true) ?: [];
            $bot['action'] = (int)$bot['action'];
        }
        return $bots;
    }

    public function checkKeywords(int $roomId, string $content): ?array {
        $bots = $this->getByRoom($roomId);
        foreach ($bots as $bot) {
            foreach ($bot['keywords'] as $keyword) {
                if ($keyword !== '' && mb_strpos($content, $keyword) !== false) {
                    return $bot;
                }
            }
        }
        return null;
    }

    public function isMuted(string $sessionId, int $roomId): ?int {
        $stmt = $this->db->prepare(
            'SELECT muted_until FROM muted_sessions WHERE session_id = ? AND room_id = ? AND (muted_until IS NULL OR muted_until > NOW()) LIMIT 1'
        );
        $stmt->execute([$sessionId, $roomId]);
        $row = $stmt->fetch();
        if (!$row) return null;
        if ($row['muted_until'] === null) return -1;
        $remaining = strtotime($row['muted_until']) - time();
        return max(0, $remaining);
    }

    public function muteSession(string $sessionId, int $roomId): void {
        $stmt = $this->db->prepare(
            'INSERT INTO muted_sessions (session_id, room_id, muted_until, created_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 5 MINUTE), NOW())'
        );
        $stmt->execute([$sessionId, $roomId]);
    }
}
