<?php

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

    $title =
        trim($data['title'] ?? $service['title']);

    $slug = generateSlug($title);

    $check = $pdo->prepare("
        SELECT id
        FROM services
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
        UPDATE services
        SET
            title = ?,
            slug = ?,
            short_description = ?,
            description = ?,
            icon = ?,
            featured_image = ?,
            status = ?
        WHERE id = ?
    ");

    $update->execute([
        $title,
        $slug,
        $data['short_description'] ?? $service['short_description'],
        $data['description'] ?? $service['description'],
        $data['icon'] ?? $service['icon'],
        $data['featured_image'] ?? $service['featured_image'],
        $data['status'] ?? $service['status'],
        $id
    ]);

    successResponse(
        null,
        'Service updated successfully'
    );

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}