<?php

require_once '../middleware/auth.php';

echo json_encode([
    'success' => true,
    'user' => $currentUser
]);