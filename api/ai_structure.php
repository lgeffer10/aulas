<?php
// c:\wamp64\www\aulas\api\ai_structure.php
header('Content-Type: application/json');

// This is a simulation of an AI response for structuring notes.
// In a real scenario, you would call OpenAI API or similar here.

$input = json_decode(file_get_contents('php://input'), true);
$content = $input['content'] ?? '';

if (empty($content)) {
    echo json_encode(['structured' => '']);
    exit;
}

// Simulated AI structuring logic (simple regex/replacements for demo)
$structured = "### Resumo da Aula\n\n";
$structured .= "**Tópicos Principais:**\n";
$lines = explode("\n", $content);
foreach ($lines as $line) {
    if (trim($line)) {
        $structured .= "- " . trim($line) . "\n";
    }
}
$structured .= "\n**Conclusão:**\nEsta aula cobriu pontos importantes sobre o tema mencionado.";

echo json_encode(['structured' => $structured]);
?>