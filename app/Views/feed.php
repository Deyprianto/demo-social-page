<?php
$title = 'Feed | AuthBoard';
ob_start();
?>

<div class="feed-container">
    <!-- Create Post Card -->
    <div class="create-post-card">
        <div class="create-post-header">
            <div class="user-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
            <h3>What's on your mind, <?= htmlspecialchars($user['name']) ?>?</h3>
        </div>
        <form method="POST" action="/feed/create" enctype="multipart/form-data" class="create-post-form" id="createPostForm">
            <textarea name="content" id="postContent" placeholder="Share something..." rows="3" required></textarea>
            
            <div class="image-preview-container" id="imagePreviewContainer" style="display: none;">
                <img id="imagePreview" src="" alt="Preview">
                <button type="button" class="remove-image-btn" id="removeImageBtn">&times;</button>
            </div>

            <div class="create-post-actions">
                <label class="image-upload-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                    Photo
                    <input type="file" name="image" id="postImage" accept="image/*" style="display: none;">
                </label>
                <button type="submit" class="btn-post">Post</button>
            </div>
        </form>
    </div>

    <!-- Posts Feed -->
    <div class="posts-feed">
        <?php if (empty($posts)): ?>
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                <h3>No posts yet</h3>
                <p>Be the first to share something!</p>
            </div>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <div class="post-card" data-post-id="<?= $post['id'] ?>">
                    <div class="post-header">
                        <div class="post-user-info">
                            <div class="user-avatar"><?= strtoupper(substr($post['user_name'], 0, 1)) ?></div>
                            <div>
                                <h4><?= htmlspecialchars($post['user_name']) ?></h4>
                                <span class="post-time"><?= timeAgo($post['created_at']) ?></span>
                            </div>
                        </div>
                        <?php if ($post['user_id'] == $user['id']): ?>
                            <form method="POST" action="/feed/delete" class="delete-post-form" onsubmit="return confirm('Delete this post?');">
                                <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                                <button type="submit" class="btn-delete" title="Delete post">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <div class="post-content">
                        <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
                        <?php if ($post['image']): ?>
                            <div class="post-image">
                                <img src="<?= htmlspecialchars($post['image']) ?>" alt="Post image">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="post-stats">
                        <span class="likes-count"><?= $post['likes_count'] ?> <?= $post['likes_count'] == 1 ? 'like' : 'likes' ?></span>
                        <span class="comments-count"><?= $post['comments_count'] ?> <?= $post['comments_count'] == 1 ? 'comment' : 'comments' ?></span>
                    </div>

                    <div class="post-actions">
                        <button class="btn-action like-btn <?= $post['user_has_liked'] ? 'liked' : '' ?>" data-post-id="<?= $post['id'] ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="<?= $post['user_has_liked'] ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                            Like
                        </button>
                        <button class="btn-action comment-toggle-btn" data-post-id="<?= $post['id'] ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                            Comment
                        </button>
                    </div>

                    <div class="comments-section" id="comments-<?= $post['id'] ?>">
                        <?php if (!empty($post['comments'])): ?>
                            <div class="comments-list">
                                <?php foreach ($post['comments'] as $comment): ?>
                                    <div class="comment">
                                        <div class="user-avatar small"><?= strtoupper(substr($comment['user_name'], 0, 1)) ?></div>
                                        <div class="comment-content">
                                            <strong><?= htmlspecialchars($comment['user_name']) ?></strong>
                                            <p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                                            <span class="comment-time"><?= timeAgo($comment['created_at']) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <form class="comment-form" data-post-id="<?= $post['id'] ?>">
                            <div class="user-avatar small"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                            <input type="text" name="content" placeholder="Write a comment..." required>
                            <button type="submit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
// Image preview
document.getElementById('postImage')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreviewContainer').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

document.getElementById('removeImageBtn')?.addEventListener('click', function() {
    document.getElementById('postImage').value = '';
    document.getElementById('imagePreviewContainer').style.display = 'none';
});

// Like functionality
document.querySelectorAll('.like-btn').forEach(btn => {
    btn.addEventListener('click', async function() {
        const postId = this.dataset.postId;
        const response = await fetch('/feed/like', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `post_id=${postId}`
        });
        
        const data = await response.json();
        if (data.success) {
            this.classList.toggle('liked', data.liked);
            const svg = this.querySelector('svg');
            svg.setAttribute('fill', data.liked ? 'currentColor' : 'none');
            
            const postCard = this.closest('.post-card');
            const likesCount = postCard.querySelector('.likes-count');
            likesCount.textContent = `${data.likes_count} ${data.likes_count === 1 ? 'like' : 'likes'}`;
        }
    });
});

// Toggle comments
document.querySelectorAll('.comment-toggle-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const postId = this.dataset.postId;
        const commentsSection = document.getElementById(`comments-${postId}`);
        commentsSection.classList.toggle('show');
        
        if (commentsSection.classList.contains('show')) {
            commentsSection.querySelector('input[name="content"]')?.focus();
        }
    });
});

// Submit comment
document.querySelectorAll('.comment-form').forEach(form => {
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const postId = this.dataset.postId;
        const content = this.querySelector('input[name="content"]').value;
        
        const response = await fetch('/feed/comment', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `post_id=${postId}&content=${encodeURIComponent(content)}`
        });
        
        const data = await response.json();
        if (data.success) {
            const commentsList = this.previousElementSibling || document.createElement('div');
            if (!this.previousElementSibling) {
                commentsList.className = 'comments-list';
                this.parentElement.insertBefore(commentsList, this);
            }
            
            const commentHtml = `
                <div class="comment">
                    <div class="user-avatar small">${data.comment.user_name.charAt(0).toUpperCase()}</div>
                    <div class="comment-content">
                        <strong>${data.comment.user_name}</strong>
                        <p>${data.comment.content}</p>
                        <span class="comment-time">Just now</span>
                    </div>
                </div>
            `;
            commentsList.insertAdjacentHTML('beforeend', commentHtml);
            this.querySelector('input[name="content"]').value = '';
            
            // Update comment count
            const postCard = this.closest('.post-card');
            const commentsCountEl = postCard.querySelector('.comments-count');
            const currentCount = parseInt(commentsCountEl.textContent);
            const newCount = currentCount + 1;
            commentsCountEl.textContent = `${newCount} ${newCount === 1 ? 'comment' : 'comments'}`;
        }
    });
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';