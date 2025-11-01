<?php
require '../config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM promotions WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: Promotion.php?deleted=1");
        exit();
    } else {
        header("Location: Promotion.php?error=1");
        exit();
    }
}
?>
