<?php

require_once __DIR__ . '/../config/database.php';

try {

    $email = 'admin@gileadhicl.com.ng';

    $check = $pdo->prepare("
        SELECT id
        FROM users
        WHERE email = ?
        LIMIT 1
    ");

    $check->execute([$email]);

    if ($check->fetch()) {
        exit('Admin user already exists');
    }

    $password = password_hash(
        'Admin@123',
        PASSWORD_DEFAULT
    );

    $stmt = $pdo->prepare("
        INSERT INTO users (
            first_name,
            last_name,
            email,
            password,
            role,
            status
        )
        VALUES (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?
        )
    ");

    $stmt->execute([
        'Super',
        'Administrator',
        $email,
        $password,
        'super_admin',
        'active'
    ]);

    echo 'Default admin created successfully';

} catch (Exception $e) {

    echo $e->getMessage();
}