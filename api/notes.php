<?php
// c:\wamp64\www\aulas\api\notes.php
require '../db.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $class_id = $_GET['class_id'] ?? null;
        if (!$class_id) {
            http_response_code(400);
            echo json_encode(['error' => 'Class ID required']);
            exit;
        }
        $stmt = $pdo->prepare("SELECT * FROM notes WHERE class_id = ? ORDER BY created_at DESC");
        $stmt->execute([$class_id]);
        echo json_encode($stmt->fetchAll());
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['class_id']) || !isset($input['content'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid input']);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO notes (class_id, content, type) VALUES (?, ?, ?)");
        $result = $stmt->execute([
            $input['class_id'],
            $input['content'],
            $input['type'] ?? 'note'
        ]);

        if ($result) {
            echo json_encode(['id' => $pdo->lastInsertId(), 'message' => 'Note created']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create note']);
        }
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID required']);
            exit;
        }
        $stmt = $pdo->prepare("DELETE FROM notes WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['message' => 'Note deleted']);
        break;
}
?>