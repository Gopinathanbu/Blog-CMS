<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$q = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';
if ($q !== '') {
    $sql = "SELECT id, title, content FROM posts WHERE title LIKE '%$q%' OR content LIKE '%$q%' ORDER BY created_at DESC";
    $res = $conn->query($sql);
    echo "<h2>Search results for: " . htmlspecialchars($q) . "</h2>";
    while($row = $res->fetch_assoc()) {
        echo '<article class="post"><h3><a href="/public/post.php?id=' . $row['id'] . '">' . htmlspecialchars($row['title']) . '</a></h3><p>' . htmlspecialchars(substr($row['content'],0,200)) . '...</p></article>';
    }
} else {
    echo '<p>Type something to search.</p>';
}

require_once __DIR__ . '/../includes/footer.php';
?>