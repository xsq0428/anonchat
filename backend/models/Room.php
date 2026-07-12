<?php

class RoomModel {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function generateCode(): string {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
        $code = '';
        for ($i = 0; $i < 6; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $code;
    }

    public function create(string $name, int $isPublic, string $creatorSession): array {
        $code = $this->generateCode();
        $stmt = $this->db->prepare(
            'INSERT INTO rooms (name, code, is_public, creator_session, created_at) VALUES (?, ?, ?, ?, NOW())'
        );
        $stmt->execute([$name, $code, $isPublic, $creatorSession]);
        $id = (int)$this->db->lastInsertId();
        return $this->findById($id);
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT id, name, code, is_public, creator_session, created_at FROM rooms WHERE id = ?');
        $stmt->execute([$id]);
        $room = $stmt->fetch();
        return $room ?: null;
    }

    public function findByCode(string $code): ?array {
        $stmt = $this->db->prepare('SELECT id, name, code, is_public, creator_session, created_at FROM rooms WHERE code = ?');
        $stmt->execute([$code]);
        $room = $stmt->fetch();
        return $room ?: null;
    }

    public function getPublicRooms(int $page = 1, int $perPage = 20): array {
        $offset = ($page - 1) * $perPage;
        $stmt = $this->db->prepare(
            'SELECT id, name, code, is_public, created_at FROM rooms WHERE is_public = 1 ORDER BY created_at DESC LIMIT ? OFFSET ?'
        );
        $stmt->execute([$perPage, $offset]);
        $list = $stmt->fetchAll();

        $countStmt = $this->db->query('SELECT COUNT(*) FROM rooms WHERE is_public = 1');
        $total = (int)$countStmt->fetchColumn();

        return ['list' => $list, 'total' => $total, 'page' => $page, 'per_page' => $perPage];
    }

    public function getMemberCount(int $roomId): int {
        $stmt = $this->db->prepare(
            'SELECT COUNT(DISTINCT session_id) FROM messages WHERE room_id = ? AND created_at > DATE_SUB(NOW(), INTERVAL 5 MINUTE)'
        );
        $stmt->execute([$roomId]);
        return (int)$stmt->fetchColumn();
    }
}
