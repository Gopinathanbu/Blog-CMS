<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT p.*, c.name AS category FROM posts p LEFT JOIN categories c ON p.category_id=c.id WHERE p.id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$post = $res->fetch_assoc();
if (!$post) {
    echo "<p>Post not found.</p>";
} else {
    ?>
    <article class="single-post">
      <h2><?php echo htmlspecialchars($post['title']); ?></h2>
      <p class="meta"><?php echo htmlspecialchars($post['category'] ?: 'Uncategorized'); ?> — <?php echo $post['created_at']; ?></p>
      <?php if ($post['image']): ?>
        <img src="/uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="">
      <?php endif; ?>
      <div class="content"><?php echo nl2br(htmlspecialchars($post['content'])); ?></div>
    </article>
    <?php
}

require_once __DIR__ . '/../includes/footer.php';
?>