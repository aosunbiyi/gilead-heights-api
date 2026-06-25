<?php

require_once '../config/cors.php';

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../helpers/response.php';

$id = (int)($_GET['id'] ?? 0);

try {

    $stmt = $pdo->prepare("
        SELECT *
        FROM trainings
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    $training = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$training) {

        errorResponse(
            'Training not found',
            404
        );
    }

    successResponse($training);

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}