<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: /admin/login.php'); exit; }
require_once __DIR__ . '/../includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare('SELECT * FROM posts WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
if (!$post) { echo 'Post not found'; exit; }

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $image_name = $post['image'];

    if (!empty($_FILES['image']['name'])) {
        $tmp = $_FILES['image']['tmp_name'];
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($tmp, __DIR__ . '/../uploads/' . $image_name);
    }
    $stmt = $conn->prepare('UPDATE posts SET title = ?, content = ?, category_id = ?, image = ? WHERE id = ?');
    $stmt->bind_param('ssisi', $title, $content, $category_id, $image_name, $id);
    if ($stmt->execute()) {
        header('Location: /admin/index.php');
        exit;
    } else {
        $err = 'DB error';
    }
}

$cats = $conn->query('SELECT id, name FROM categories');
require_once __DIR__ . '/../includes/header.php';
?>
<h2>Edit Post</h2>
<?php if ($err) echo '<p class="error">'.htmlspecialchars($err).'</p>'; ?>
<form method="post" enctype="multipart/form-data">
  <label>Title<br><input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required></label><br>
  <label>Category<br>
    <select name="category_id">
      <option value="">-- Select --</option>
      <?php while($c = $cats->fetch_assoc()): ?>
        <option value="<?php echo $c['id']; ?>" <?php if ($c['id']==$post['category_id']) echo 'selected'; ?>><?php echo htmlspecialchars($c['name']); ?></option>
      <?php endwhile; ?>
    </select>
  </label><br>
  <label>Content<br><textarea name="content" rows="10" required><?php echo htmlspecialchars($post['content']); ?></textarea></label><br>
  <label>Image<br><input type="file" name="image" accept="image/*"></label><br>
  <button type="submit">Update</button>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>