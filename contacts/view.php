<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../middleware/auth.php';
require_once '../helpers/response.php';

authenticate();

$id = (int)($_GET['id'] ?? 0);

try {

    $stmt = $pdo->prepare("
        SELECT *
        FROM contact_messages
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    $message = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$message) {
        errorResponse(
            'Message not found',
            404
        );
    }

    successResponse($message);

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}