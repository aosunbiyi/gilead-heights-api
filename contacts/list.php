<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../middleware/auth.php';
require_once '../helpers/response.php';

authenticate();

$page = (int)($_GET['page'] ?? 1);
$limit = (int)($_GET['limit'] ?? 20);

$offset = ($page - 1) * $limit;

try {

    $count = $pdo->query("
        SELECT COUNT(*) total
        FROM contact_messages
    ");

    $total = $count->fetch()['total'];

    $stmt = $pdo->prepare("
        SELECT *
        FROM contact_messages
        ORDER BY created_at DESC
        LIMIT ?
        OFFSET ?
    ");

    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);

    $stmt->execute();

    successResponse([
        'messages' => $stmt->fetchAll(PDO::FETCH_ASSOC),
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => (int)$total,
            'pages' => ceil($total / $limit)
        ]
    ]);

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}