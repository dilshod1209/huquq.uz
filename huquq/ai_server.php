<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['reply' => 'Faqat POST so‘rov qabul qilinadi']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$message = $input['message'] ?? '';

if (empty($message)) {
    echo json_encode(['reply' => 'Savol yozing']);
    exit;
}

// Ollama yordamida ariza olish
$command = 'ollama run llama3.1:8b "' . escapeshellarg($message) . '" 2>&1';
$output = shell_exec($command);

$reply = $output ?: "Javob olishda xatolik. Birozdan keyin urining.";

echo json_encode(['reply' => trim($reply)]);
?>