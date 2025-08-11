<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$sql = "SELECT p.id, p.title, p.content, p.created_at, c.name AS category
        FROM posts p LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.created_at DESC";
$res = $conn->query($sql);
?>

<h2>Latest Posts</h2>
<div class="posts">
<?php while($row = $res->fetch_assoc()): ?>
  <article class="post">
    <h3><a href="/public/post.php?id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['title']); ?></a></h3>
    <p class="meta"><?php echo htmlspecialchars($row['category'] ?: 'Uncategorized'); ?> — <?php echo $row['created_at']; ?></p>
    <p><?php echo nl2br(htmlspecialchars(substr($row['content'],0,250))); ?>...</p>
  </article>
<?php endwhile; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>