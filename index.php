<?php
$host = getenv('DB_HOST') ?: 'db';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: 'root123';
$dbname = getenv('DB_NAME') ?: 'bookstore';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Ket noi that bai: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
$result = $conn->query("SELECT id, title, author, price FROM books");
?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><title>Bookstore</title></head>
<body>
    <h2>Danh sach sach trong cua hang</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr><th>ID</th><th>Ten sach</th><th>Tac gia</th><th>Gia</th></tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['author']) ?></td>
            <td><?= number_format($row['price']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
