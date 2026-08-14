<?php

require_once __DIR__ . '/../classes/Database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pdo = Database::getInstance();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit("NO SESSION USER");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {

    $id = (int)$_POST['id'];

    $stmt = $pdo->prepare("
        UPDATE events
        SET title = ?, genre = ?, location = ?, country = ?, date = ?, rating = ?
        WHERE id = ? AND user_id = ?
    ");

    $stmt->execute([
        $_POST['title'] ?? '',
        $_POST['genre'] ?? '',
        $_POST['location'] ?? '',
        $_POST['country'] ?? '',
        $_POST['date'] ?? '',
        $_POST['rating'] ?? 1,
        $id,
        $_SESSION['user_id'],
    ]);

    echo "OK";
} else {
    http_response_code(400);
    echo "BAD REQUEST";
}

