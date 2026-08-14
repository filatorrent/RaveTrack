<?php

require_once __DIR__ . '/../classes/Database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pdo = Database::getInstance();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit(json_encode(["error" => "NO SESSION USER"]));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare("
        INSERT INTO events (user_id, title, genre, location, country, date, rating)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $_SESSION['user_id'],
        $_POST['title'] ?? '',
        $_POST['genre'] ?? '',
        $_POST['location'] ?? '',
        $_POST['country'] ?? '',
        $_POST['date'] ?? '',
        $_POST['rating'] ?? 1
    ]);

    $newId = $pdo->lastInsertId();

    echo json_encode([
        "id" => (int)$newId,
        "title" => $_POST['title'] ?? '',
        "genre" => $_POST['genre'] ?? '',
        "location" => $_POST['location'] ?? '',
        "country" => $_POST['country'] ?? '',
        "date" => $_POST['date'] ?? '',
        "rating" => (int)($_POST['rating'] ?? 1)
    ]);
}