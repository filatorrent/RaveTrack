<?php

require '../classes/Database.php';

session_start();
$pdo = Database::getInstance();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit("NO SESSION USER");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {

    $id = (int)$_POST['id'];

    $stmt = $pdo->prepare("
        DELETE FROM events
        WHERE id = ? AND user_id = ?
    ");

    $stmt->execute([
        $id,
        $_SESSION['user_id']
    ]);

    if ($stmt->rowCount() > 0) {
        echo "OK";
    } else {
        echo "NOT FOUND OR NOT YOURS";
    }
} else {
    http_response_code(400);
    echo "BAD REQUEST";
}
