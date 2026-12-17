<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/helpers.php';
echo json_encode(db_recent_transactions(), JSON_UNESCAPED_UNICODE);
