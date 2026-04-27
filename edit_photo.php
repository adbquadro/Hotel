<?php
require_once 'config.php';

// Создаём папку для фото, если её нет
$uploadDir = 'uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $guestId = (int)$_POST['guest_id'];
    
    if ($guestId <= 0) {
        header('Location: admin.php?error=invalid_id');
        exit;
    }
    
    // Проверяем, существует ли гость
    $stmt = $pdo->prepare("SELECT id, photo_path FROM guests WHERE id = ?");
    $stmt->execute([$guestId]);
    $guest = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$guest) {
        header('Location: admin.php?error=guest_not_found');
        exit;
    }
    
    // Обработка загруженного фото
    if (isset($_FILES['new_photo']) && $_FILES['new_photo']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['new_photo']['tmp_name'];
        $fileName = $_FILES['new_photo']['name'];
        $fileSize = $_FILES['new_photo']['size'];
        $fileType = $_FILES['new_photo']['type'];
        
        // Проверка размера (5 МБ максимум)
        if ($fileSize > 5 * 1024 * 1024) {
            header('Location: admin.php?error=file_too_large');
            exit;
        }
        
        // Разрешаем только jpg, jpeg, png
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($fileType, $allowedTypes)) {
            header('Location: admin.php?error=invalid_file_type');
            exit;
        }
        
        // Удаляем старое фото, если оно существует
        if (!empty($guest['photo_path']) && file_exists($guest['photo_path'])) {
            unlink($guest['photo_path']);
        }
        
        // Генерируем уникальное имя файла
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFileName = 'guest_' . $guestId . '_' . time() . '.' . $fileExtension;
        $destPath = $uploadDir . $newFileName;
        
        // Перемещаем загруженный файл
        if (move_uploaded_file($fileTmpPath, $destPath)) {
            // Обновляем путь к фото в базе данных
            $updateStmt = $pdo->prepare("UPDATE guests SET photo_path = ? WHERE id = ?");
            $updateStmt->execute([$destPath, $guestId]);
            
            header('Location: admin.php?success=photo_updated');
            exit;
        } else {
            header('Location: admin.php?error=upload_failed');
            exit;
        }
    } else {
        header('Location: admin.php?error=no_file');
        exit;
    }
} else {
    header('Location: admin.php');
    exit;
}
?>