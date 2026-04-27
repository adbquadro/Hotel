<?php
require_once 'config.php';

// Добавляем 100 банок к текущему складу (удобно для тестирования)
$stmt = $pdo->prepare("UPDATE inventory SET red_bull_count = red_bull_count + 100 WHERE id = 1");
$stmt->execute();

header('Location: index.php?success=restocked');
exit;
?>