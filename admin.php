<?php
require_once 'config.php';

// Получаем список всех гостей
$stmtGuests = $pdo->query("SELECT id, first_name, last_name, checkin_date, red_bull_used, photo_path FROM guests ORDER BY checkin_date DESC");
$guests = $stmtGuests->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель | Управление фото гостей</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>👑 Админ-панель отеля</h1>
        <a href="index.php" class="btn-admin" style="background: #6c757d;">← На главную</a>
    </div>

    <div class="card">
        <h2>🖼️ Управление фотографиями гостей</h2>
        <p class="info-text">Здесь вы можете изменить фото любого заселившегося гостя</p>
        
        <?php if (empty($guests)): ?>
            <p>Пока нет гостей в отеле.</p>
        <?php else: ?>
            <div class="admin-guests-grid">
                <?php foreach ($guests as $guest): ?>
                    <div class="admin-guest-card">
                        <div class="admin-photo-container">
                            <?php if (!empty($guest['photo_path']) && file_exists($guest['photo_path'])): ?>
                                <img src="<?= htmlspecialchars($guest['photo_path']) ?>" alt="Фото" class="admin-photo">
                            <?php else: ?>
                                <div class="no-photo-small">📷 Нет фото</div>
                            <?php endif; ?>
                        </div>
                        <div class="admin-guest-info">
                            <h4><?= htmlspecialchars($guest['first_name']) ?> <?= htmlspecialchars($guest['last_name']) ?></h4>
                            <p class="guest-date">Заселён: <?= date('d.m.Y', strtotime($guest['checkin_date'])) ?></p>
                            <p class="red-bull-status">🥤 <?= $guest['red_bull_used'] ? 'Red Bull выдан' : 'Red Bull не выдан' ?></p>
                            
                            <form action="edit_photo.php" method="POST" enctype="multipart/form-data" class="edit-photo-form">
                                <input type="hidden" name="guest_id" value="<?= $guest['id'] ?>">
                                <div class="form-group-small">
                                    <label>📸 Сменить фото:</label>
                                    <input type="file" name="new_photo" accept="image/jpeg,image/png,image/jpg" required>
                                </div>
                                <button type="submit" class="btn-edit">🔄 Обновить фото</button>
                            </form>
                            
                            <form action="delete_guest.php" method="POST" class="delete-form" onsubmit="return confirm('Удалить гостя <?= htmlspecialchars($guest['first_name']) ?> <?= htmlspecialchars($guest['last_name']) ?>?')">
                                <input type="hidden" name="guest_id" value="<?= $guest['id'] ?>">
                                <button type="submit" class="btn-delete">🗑️ Удалить гостя</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>