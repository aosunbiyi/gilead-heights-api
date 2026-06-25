<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../helpers/response.php';

$id = $_GET['id'] ?? 0;

try {

    $stmt = $pdo->prepare("
        SELECT *
        FROM projects
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    $project = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$project) {
        errorResponse(
            'Project not found',
            404
        );
    }

    successResponse($project);

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}