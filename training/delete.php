<?php

require_once '../config/cors.php';

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../middleware/auth.php';
require_once '../helpers/response.php';

authenticate();

$id = (int)($_GET['id'] ?? 0);

try {

    $stmt = $pdo->prepare("
        DELETE FROM trainings
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {

        errorResponse(
            'Training not found',
            404
        );
    }

    successResponse(
        null,
        'Training deleted successfully'
    );

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}