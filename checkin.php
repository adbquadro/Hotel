<?php
require_once 'config.php';

// Создаём папку для фото, если её нет
$uploadDir = 'uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name'] ?? '');
    $photoPath = null;

    if (empty($firstName) || empty($lastName)) {
        header('Location: index.php?error=empty_fields');
        exit;
    }

    // Обработка загруженного фото
    if (isset($_FILES['guest_photo']) && $_FILES['guest_photo']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['guest_photo']['tmp_name'];
        $fileName = $_FILES['guest_photo']['name'];
        $fileSize = $_FILES['guest_photo']['size'];
        $fileType = $_FILES['guest_photo']['type'];

        // Проверка размера (5 МБ максимум)
        if ($fileSize > 5 * 1024 * 1024) {
            header('Location: index.php?error=file_too_large');
            exit;
        }

        // Разрешаем только jpg, jpeg, png
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($fileType, $allowedTypes)) {
            header('Location: index.php?error=invalid_file_type');
            exit;
        }

        // Генерируем уникальное имя файла
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFileName = uniqid('guest_', true) . '.' . $fileExtension;
        $destPath = $uploadDir . $newFileName;

        // Перемещаем загруженный файл
        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $photoPath = $destPath;
        } else {
            header('Location: index.php?error=upload_failed');
            exit;
        }
    }

    try {
        // Начинаем транзакцию
        $pdo->beginTransaction();

        // Проверяем текущий запас Red Bull
        $stmt = $pdo->query("SELECT red_bull_count FROM inventory WHERE id = 1 FOR UPDATE");
        $inv = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$inv || $inv['red_bull_count'] <= 0) {
            $pdo->rollBack();
            header('Location: index.php?error=no_redbull');
            exit;
        }

        $newCount = $inv['red_bull_count'] - 1;

        // Обновляем склад
        $updateInv = $pdo->prepare("UPDATE inventory SET red_bull_count = ? WHERE id = 1");
        $updateInv->execute([$newCount]);

        // Добавляем гостя в базу с фото
        $insertGuest = $pdo->prepare("INSERT INTO guests (first_name, last_name, red_bull_used, photo_path) VALUES (?, ?, 1, ?)");
        $insertGuest->execute([$firstName, $lastName, $photoPath]);

        $pdo->commit();

        header('Location: index.php?success=ok');
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        header('Location: index.php?error=db_error');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>