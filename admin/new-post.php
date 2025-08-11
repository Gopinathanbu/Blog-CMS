<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: /admin/login.php'); exit; }
require_once __DIR__ . '/../includes/db.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $image_name = '';

    if (!empty($_FILES['image']['name'])) {
        $tmp = $_FILES['image']['tmp_name'];
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($tmp, __DIR__ . '/../uploads/' . $image_name);
    }
    $stmt = $conn->prepare('INSERT INTO posts (title, content, category_id, image, created_at) VALUES (?, ?, ?, ?, NOW())');
    $stmt->bind_param('ssis', $title, $content, $category_id, $image_name);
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
<h2>Create Post</h2>
<?php if ($err) echo '<p class="error">'.htmlspecialchars($err).'</p>'; ?>
<form method="post" enctype="multipart/form-data">
  <label>Title<br><input type="text" name="title" required></label><br>
  <label>Category<br>
    <select name="category_id">
      <option value="">-- Select --</option>
      <?php while($c = $cats->fetch_assoc()): ?>
        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
      <?php endwhile; ?>
    </select>
  </label><br>
  <label>Content<br><textarea name="content" rows="10" required></textarea></label><br>
  <label>Image<br><input type="file" name="image" accept="image/*"></label><br>
  <button type="submit">Create</button>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>