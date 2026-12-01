<?php
// Member 3: Read feature
require_once '../config/db.php';

// Allow GET only
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$search = trim($_GET['search'] ?? '');
$like = "%$search%";   // an empty search matches everything

try {
    $stmt = $pdo->prepare(
        'SELECT id, name, course, year_level FROM students
         WHERE name LIKE ? OR course LIKE ?
         ORDER BY name'
    );
    $stmt->execute([$like, $like]);
    respond(['success' => true, 'data' => $stmt->fetchAll()]);
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Could not load students'], 500);
}