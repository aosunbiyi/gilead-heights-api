<?php

header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../middleware/auth.php';
require_once '../helpers/response.php';

authenticate();

$page = (int) ($_GET['page'] ?? 1);
$limit = (int) ($_GET['limit'] ?? 10);

if ($page < 1) {
    $page = 1;
}

if ($limit < 1) {
    $limit = 10;
}

$offset = ($page - 1) * $limit;

$search = trim($_GET['search'] ?? '');
$role = trim($_GET['role'] ?? '');
$status = trim($_GET['status'] ?? '');

$where = [];
$params = [];

if (!empty($search)) {

    $where[] = "(
        first_name LIKE ?
        OR last_name LIKE ?
        OR email LIKE ?
    )";

    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}

if (!empty($role)) {
    $where[] = "role = ?";
    $params[] = $role;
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
        FROM users
        {$sqlWhere}
    ";

    $countStmt =
        $pdo->prepare($countQuery);

    $countStmt->execute($params);

    $total =
        (int) $countStmt->fetch()['total'];

    $query = "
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
        {$sqlWhere}
        ORDER BY id DESC
        LIMIT {$limit}
        OFFSET {$offset}
    ";

    $stmt =
        $pdo->prepare($query);

    $stmt->execute($params);

    $users =
        $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );

    successResponse([
        'users' => $users,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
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