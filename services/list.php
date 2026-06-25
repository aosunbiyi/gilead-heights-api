<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../helpers/response.php';

$page = (int)($_GET['page'] ?? 1);
$limit = (int)($_GET['limit'] ?? 10);

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');

$where = [];
$params = [];

if (!empty($search)) {
    $where[] = "title LIKE ?";
    $params[] = "%{$search}%";
}

if (!empty($status)) {
    $where[] = "status = ?";
    $params[] = $status;
}

$sqlWhere = '';

if (!empty($where)) {
    $sqlWhere =
        'WHERE ' . implode(
            ' AND ',
            $where
        );
}

try {

    $countQuery = "
        SELECT COUNT(*) AS total
        FROM services
        {$sqlWhere}
    ";

    $countStmt =
        $pdo->prepare($countQuery);

    $countStmt->execute($params);

    $total =
        $countStmt->fetch()['total'];

    $query = "
        SELECT *
        FROM services
        {$sqlWhere}
        ORDER BY id DESC
        LIMIT {$limit}
        OFFSET {$offset}
    ";

    $stmt =
        $pdo->prepare($query);

    $stmt->execute($params);

    $services =
        $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );

    successResponse([
        'services' => $services,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => (int) $total,
            'pages' => ceil(
                $total / $limit
            ),
        ],
    ]);

} catch (PDOException $e) {

    errorResponse(
        $e->getMessage(),
        500
    );
}