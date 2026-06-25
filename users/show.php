<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../middleware/auth.php';
require_once '../helpers/response.php';

authenticate();

$id = (int)($_GET['id'] ?? 0);

try {

    $stmt = $pdo->prepare("
        SELECT
            id,
            first_name,
            last_name,
            email,
            role,
            status,
            last_login,
            created_at
        FROM users
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        errorResponse(
            'User not found',
            404
        );
    }

    successResponse($user);

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}