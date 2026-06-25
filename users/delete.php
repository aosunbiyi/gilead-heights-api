<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../middleware/auth.php';
require_once '../helpers/response.php';

authenticate();

$id = (int)($_GET['id'] ?? 0);

if ($id === 1) {
    errorResponse(
        'Primary administrator cannot be deleted'
    );
}

try {

    $stmt = $pdo->prepare("
        DELETE FROM users
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {
        errorResponse(
            'User not found',
            404
        );
    }

    successResponse(
        null,
        'User deleted successfully'
    );

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}