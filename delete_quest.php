<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $guestId = (int)$_POST['guest_id'];
    
    if ($guestId <= 0) {
        header('Location: admin.php?error=invalid_id');
        exit;
    }
    
    // Получаем путь к фото перед удалением
    $stmt = $pdo->prepare("SELECT photo_path FROM guests WHERE id = ?");
    $stmt->execute([$guestId]);
    $guest = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Удаляем фото, если оно существует
    if ($guest && !empty($guest['photo_path']) && file_exists($guest['photo_path'])) {
        unlink($guest['photo_path']);
    }
    
    // Удаляем запись о госте
    $deleteStmt = $pdo->prepare("DELETE FROM guests WHERE id = ?");
    $deleteStmt->execute([$guestId]);
    
    header('Location: admin.php?success=guest_deleted');
    exit;
} else {
    header('Location: admin.php');
    exit;
}
?>