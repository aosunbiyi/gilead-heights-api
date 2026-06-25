<?php

$host = "localhost";
$dbname = "otkatwdn_gilead_db";
$username = "otkatwdn_otkatwdn";
$password = "GoodGod500###";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch(PDOException $e) {

    die(
        json_encode([
            "success" => false,
            "message" => $e->getMessage()
        ])
    );
}