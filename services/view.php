<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../helpers/response.php';

$id = (int)($_GET['id'] ?? 0);

try {

    $stmt = $pdo->prepare("
        SELECT *
        FROM services
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    $service = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$service) {
        errorResponse(
            'Service not found',
            404
        );
    }

    successResponse($service);

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}