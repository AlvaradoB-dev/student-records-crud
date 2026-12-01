<?php
// Member 2: Create feature
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$input  = getJsonInput();
$name   = trim($input['name'] ?? '');
$course = trim($input['course'] ?? '');
$year   = filter_var($input['year_level'] ?? null, FILTER_VALIDATE_INT);

$stmt = $pdo->prepare('INSERT INTO students (name, course, year_level) VALUES (?, ?, ?)');
$stmt->execute([$name, $course, $year]);

respond(['success' => true, 'id' => (int) $pdo->lastInsertId()], 201);