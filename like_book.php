<?php
require 'db.php';
if (isset($_GET['id'])) {
    $stmt = $conn->prepare("UPDATE Resources SET likes_count = likes_count + 1 WHERE resource_id = ?");
    $stmt->execute([$_GET['id']]);
}
header("Location: home.php"); exit;
?>