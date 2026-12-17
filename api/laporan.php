<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/helpers.php';
echo json_encode(['periode'=>'bulan','data'=>db_revenue_chart()], JSON_UNESCAPED_UNICODE);
