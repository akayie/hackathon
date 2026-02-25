<?php
require 'db.php';
if (isset($_GET['id'])) {
    $stmt = $conn->prepare("DELETE FROM Resources WHERE resource_id = ?");
    $stmt->execute([$_GET['id']]);
}
header("Location: admin.php");
exit;
?>