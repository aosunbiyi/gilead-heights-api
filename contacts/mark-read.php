<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../middleware/auth.php';
require_once '../helpers/response.php';

authenticate();

$id = (int)($_GET['id'] ?? 0);

try {

    $stmt = $pdo->prepare("
        UPDATE contact_messages
        SET is_read = 1
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    successResponse(
        null,
        'Message marked as read'
    );

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}