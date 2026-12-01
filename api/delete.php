<?php
// Member 5: Delete feature
require_once '../config/db.php';

// TODO: allow DELETE only, DELETE with a prepared statement,
// 404 if id not found.



// Rule 1: reject other methods
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

// Rule 2: validate on the server
$input = getJsonInput();
$id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    respond(['success' => false, 'message' => 'Invalid student id'], 400);
}

try {
    // Rule 3: prepared statement only
    $stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {
        respond(['success' => false, 'message' => 'Student not found'], 404);
    }

    respond(['success' => true]);
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Database error'], 500);
}