<?php

// require_once("classes/Database.php");

$db = Database::getInstance();

$userId = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT * FROM events WHERE user_id = ?");
$stmt->execute([$userId]);

$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<script>
    const userEvents = <?= json_encode($events) ?>;
</script>