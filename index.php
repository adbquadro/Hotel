<?php
require_once 'config.php';

// Получаем текущий запас Red Bull
$stmt = $pdo->query("SELECT red_bull_count FROM inventory WHERE id = 1");
$inventory = $stmt->fetch(PDO::FETCH_ASSOC);
$redBullCount = $inventory ? $inventory['red_bull_count'] : 0;

// Получаем список всех гостей
$stmtGuests = $pdo->query("SELECT id, first_name, last_name, checkin_date, red_bull_used, photo_path FROM guests ORDER BY checkin_date DESC");
$guests = $stmtGuests->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мини-отель | Заселение с фото</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>🏨 Мини-отель "Альпика"</h1>
        <a href="admin.php" class="btn-admin">👑 Админ-панель</a>
    </div>

    <!-- Карточка запасов -->
    <div class="card inventory-card">
        <div>
            📦 <strong>Склад Red Bull</strong> (на каждого гостя выдаётся 1 банка)
        </div>
        <div class="red-count">🥤 <?= (int)$redBullCount ?> банок</div>
    </div>

    <!-- Форма заселения с фото -->
    <div class="card">
        <h2>📝 Заселить гостя</h2>
        <form action="checkin.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Имя</label>
                <input type="text" name="first_name" placeholder="Например: Иван" required>
            </div>
            <div class="form-group">
                <label>Фамилия</label>
                <input type="text" name="last_name" placeholder="Например: Петров" required>
            </div>
            <div class="form-group">
                <label>📸 Фото гостя (jpg, png, до 5 МБ)</label>
                <input type="file" name="guest_photo" accept="image/jpeg,image/png,image/jpg">
            </div>
            <button type="submit">✅ Заселить (списать 1 банку)</button>
        </form>
    </div>

    <!-- Список постояльцев -->
    <div class="card">
        <h2>👥 История заселений</h2>
        <?php if (empty($guests)): ?>
            <p>Пока нет гостей. Заселите первого!</p>
        <?php else: ?>
            <div class="guests-grid">
                <?php foreach ($guests as $guest): ?>
                    <div class="guest-card">
                        <?php if (!empty($guest['photo_path']) && file_exists($guest['photo_path'])): ?>
                            <img src="<?= htmlspecialchars($guest['photo_path']) ?>" alt="Фото гостя" class="guest-photo">
                        <?php else: ?>
                            <div class="no-photo">📷 Нет фото</div>
                        <?php endif; ?>
                        <div class="guest-info">
                            <h3><?= htmlspecialchars($guest['first_name']) ?> <?= htmlspecialchars($guest['last_name']) ?></h3>
                            <p>🕒 Заселён: <?= date('d.m.Y H:i', strtotime($guest['checkin_date'])) ?></p>
                            <p>🥤 Red Bull: <?= $guest['red_bull_used'] ? '✅ Выдан' : '❌ Не выдан' ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <div style="text-align: right; margin-top: 10px;">
        <a href="restock.php" class="btn btn-small" style="background: #475569;">➕ Добавить 100 банок (тест)</a>
    </div>
</div>
</body>
</html>