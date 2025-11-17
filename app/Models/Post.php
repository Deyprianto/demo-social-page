<?php
namespace App\Models;

use PDO;

class Post {
    private static function connect(): PDO {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $db = getenv('DB_NAME') ?: 'authboard';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: '';
        $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $pdo;
    }

    public static function create(int $userId, string $content, ?string $image = null): int {
        $stmt = self::connect()->prepare('INSERT INTO posts (user_id, content, image) VALUES (?, ?, ?)');
        $stmt->execute([$userId, $content, $image]);
        return (int)self::connect()->lastInsertId();
    }

    public static function getAll(): array {
        $sql = 'SELECT p.*, u.name as user_name, u.email as user_email,
                (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as likes_count,
                (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comments_count
                FROM posts p
                JOIN users u ON p.user_id = u.id
                ORDER BY p.created_at DESC';
        $stmt = self::connect()->query($sql);
        return $stmt->fetchAll();
    }

    public static function getById(int $id): ?array {
        $stmt = self::connect()->prepare('SELECT p.*, u.name as user_name FROM posts p JOIN users u ON p.user_id = u.id WHERE p.id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function delete(int $id, int $userId): bool {
        $stmt = self::connect()->prepare('DELETE FROM posts WHERE id = ? AND user_id = ?');
        return $stmt->execute([$id, $userId]);
    }

    public static function hasUserLiked(int $postId, int $userId): bool {
        $stmt = self::connect()->prepare('SELECT COUNT(*) FROM likes WHERE post_id = ? AND user_id = ?');
        $stmt->execute([$postId, $userId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function toggleLike(int $postId, int $userId): bool {
        $pdo = self::connect();
        
        if (self::hasUserLiked($postId, $userId)) {
            $stmt = $pdo->prepare('DELETE FROM likes WHERE post_id = ? AND user_id = ?');
            $stmt->execute([$postId, $userId]);
            return false; // unliked
        } else {
            $stmt = $pdo->prepare('INSERT INTO likes (post_id, user_id) VALUES (?, ?)');
            $stmt->execute([$postId, $userId]);
            return true; // liked
        }
    }

    public static function addComment(int $postId, int $userId, string $content): int {
        $stmt = self::connect()->prepare('INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)');
        $stmt->execute([$postId, $userId, $content]);
        return (int)self::connect()->lastInsertId();
    }

    public static function getComments(int $postId): array {
        $sql = 'SELECT c.*, u.name as user_name 
                FROM comments c 
                JOIN users u ON c.user_id = u.id 
                WHERE c.post_id = ? 
                ORDER BY c.created_at ASC';
        $stmt = self::connect()->prepare($sql);
        $stmt->execute([$postId]);
        return $stmt->fetchAll();
    }

    public static function getLikesCount(int $postId): int {
        $stmt = self::connect()->prepare('SELECT COUNT(*) FROM likes WHERE post_id = ?');
        $stmt->execute([$postId]);
        return (int)$stmt->fetchColumn();
    }
}