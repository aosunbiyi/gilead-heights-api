<?php

require_once '../config/cors.php';

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../middleware/auth.php';
require_once '../helpers/request.php';
require_once '../helpers/response.php';
require_once '../helpers/slug.php';

authenticate();

$id = (int)($_GET['id'] ?? 0);

$data = getRequestBody();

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

    $title =
        trim($data['title'] ?? $training['title']);

    $slug = generateSlug($title);

    $check = $pdo->prepare("
        SELECT id
        FROM trainings
        WHERE slug = ?
        AND id != ?
    ");

    $check->execute([
        $slug,
        $id
    ]);

    if ($check->fetch()) {
        $slug .= '-' . time();
    }

    $update = $pdo->prepare("
        UPDATE trainings
        SET
            title = ?,
            slug = ?,
            duration = ?,
            price = ?,
            short_description = ?,
            description = ?,
            featured_image = ?,
            status = ?
        WHERE id = ?
    ");

    $update->execute([
        $title,
        $slug,
        $data['duration'] ?? $training['duration'],
        $data['price'] ?? $training['price'],
        $data['short_description'] ?? $training['short_description'],
        $data['description'] ?? $training['description'],
        $data['featured_image'] ?? $training['featured_image'],
        $data['status'] ?? $training['status'],
        $id
    ]);

    successResponse(
        null,
        'Training updated successfully'
    );

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}