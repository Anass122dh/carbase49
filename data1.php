<?php
require_once 'db.php';

$stmt = $pdo->query("SELECT * FROM cars WHERE status = 'available' ORDER BY id DESC");
$cars = $stmt->fetchAll();