<?php
// c:\wamp64\www\aulas\api\classes.php
require '../db.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $stmt = $pdo->query("SELECT * FROM classes ORDER BY created_at DESC");
        echo json_encode($stmt->fetchAll());
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['title'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid input']);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO classes (title, description, color) VALUES (?, ?, ?)");
        $result = $stmt->execute([
            $input['title'],
            $input['description'] ?? '',
            $input['color'] ?? 'blue'
        ]);

        if ($result) {
            echo json_encode(['id' => $pdo->lastInsertId(), 'message' => 'Class created']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create class']);
        }
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID required']);
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM classes WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['message' => 'Class deleted']);
        break;
}
?>