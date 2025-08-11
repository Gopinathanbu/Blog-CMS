<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: /admin/login.php');
    exit;
}
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$res = $conn->query('SELECT p.id, p.title, p.created_at FROM posts p ORDER BY p.created_at DESC');
?>
<h2>Admin Dashboard</h2>
<p><a href="/admin/new-post.php">Create New Post</a></p>
<table class="admin-table">
  <tr><th>Title</th><th>Created</th><th>Actions</th></tr>
  <?php while($r = $res->fetch_assoc()): ?>
    <tr>
      <td><?php echo htmlspecialchars($r['title']); ?></td>
      <td><?php echo $r['created_at']; ?></td>
      <td><a href="/admin/edit-post.php?id=<?php echo $r['id']; ?>">Edit</a> | <a href="/admin/delete-post.php?id=<?php echo $r['id']; ?>" onclick="return confirm('Delete?')">Delete</a></td>
    </tr>
  <?php endwhile; ?>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>