<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Post;

class FeedController extends Controller {
    public function index() {
        $user = Session::get('user');
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $posts = Post::getAll();
        
        // Check which posts current user has liked
        foreach ($posts as &$post) {
            $post['user_has_liked'] = Post::hasUserLiked($post['id'], $user['id']);
            $post['comments'] = Post::getComments($post['id']);
        }

        $this->view('feed.php', ['user' => $user, 'posts' => $posts]);
    }

    public function create() {
        $user = Session::get('user');
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $content = trim($_POST['content'] ?? '');
        if (empty($content)) {
            header('Location: /feed');
            exit;
        }

        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $imagePath = $this->handleImageUpload($_FILES['image']);
        }

        Post::create($user['id'], $content, $imagePath);
        header('Location: /feed');
    }

    public function toggleLike() {
        $user = Session::get('user');
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }

        $postId = (int)($_POST['post_id'] ?? 0);
        if ($postId <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid post ID']);
            exit;
        }

        $liked = Post::toggleLike($postId, $user['id']);
        $likesCount = Post::getLikesCount($postId);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'liked' => $liked,
            'likes_count' => $likesCount
        ]);
    }

    public function addComment() {
        $user = Session::get('user');
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }

        $postId = (int)($_POST['post_id'] ?? 0);
        $content = trim($_POST['content'] ?? '');

        if ($postId <= 0 || empty($content)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid data']);
            exit;
        }

        $commentId = Post::addComment($postId, $user['id'], $content);
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'comment' => [
                'id' => $commentId,
                'user_name' => $user['name'],
                'content' => $content,
                'created_at' => date('Y-m-d H:i:s')
            ]
        ]);
    }

    private function handleImageUpload(array $file): ?string {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 5 * 1024 * 1024; // 5MB

        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }

        if ($file['size'] > $maxSize) {
            return null;
        }

        $uploadDir = __DIR__ . '/../../public/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('post_', true) . '.' . $extension;
        $destination = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return '/uploads/' . $filename;
        }

        return null;
    }

    public function delete() {
        $user = Session::get('user');
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $postId = (int)($_POST['post_id'] ?? 0);
        Post::delete($postId, $user['id']);
        
        header('Location: /feed');
    }
}