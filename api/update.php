<?php
// Member 4: Update feature
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$input  = getJsonInput();
$id     = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
$name   = trim($input['name'] ?? '');
$course = trim($input['course'] ?? '');
$year   = filter_var($input['year_level'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $name === '' || $course === '' || $year === false || $year < 1 || $year > 5) {
    respond(['success' => false, 'message' => 'Invalid input'], 400);
}

// Check the id exists first (see the note below)
$check = $pdo->prepare('SELECT id FROM students WHERE id = ?');
$check->execute([$id]);
if (!$check->fetch()) {
    respond(['success' => false, 'message' => 'Student not found'], 404);
}

$stmt = $pdo->prepare('UPDATE students SET name = ?, course = ?, year_level = ? WHERE id = ?');
$stmt->execute([$name, $course, $year, $id]);

respond(['success' => true]);

