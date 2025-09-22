<?php
require '../vendor/autoload.php';
use GuzzleHttp\Client;

header('Content-Type: application/json');

// Fetch Questions from GPT
function fetchQuestions($subject, $level, $numQuestions) {
    $client = new Client();
    $apiKey = file_get_contents('../api_token.txt'); // Read API key from file

    // GPT-3.5-Turbo prompt
    $prompt = "Generate $numQuestions multiple-choice questions on '$subject' at $level level. 
               Provide 4 options (A, B, C, D) and specify the correct answer.";

    try {
        // API request to OpenAI
        $response = $client->post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'model' => 'gpt-3.5-turbo',
                'messages' => [['role' => 'user', 'content' => $prompt]],
                'max_tokens' => 1000,
            ]
        ]);

        $output = json_decode($response->getBody(), true);
        $content = $output['choices'][0]['message']['content'] ?? '';

        return parseQuestions($content);
    } catch (Exception $e) {
        return ['error' => 'Failed to fetch questions. Please try again later.'];
    }
}

// Parse GPT response into structured JSON
function parseQuestions($content) {
    $lines = explode("\n", $content);
    $questions = [];
    $currentQuestion = [];

    foreach ($lines as $line) {
        $line = trim($line);
        if (preg_match('/^\d+\./', $line)) {
            if (!empty($currentQuestion)) $questions[] = $currentQuestion;
            $currentQuestion = ['question' => preg_replace('/^\d+\.\s*/', '', $line), 'options' => []];
        } elseif (preg_match('/^[A-D]\)/', $line)) {
            $currentQuestion['options'][] = substr($line, 3);
        } elseif (preg_match('/Correct answer: ([A-D])/', $line, $matches)) {
            $currentQuestion['answer'] = $matches[1];
        }
    }
    if (!empty($currentQuestion)) $questions[] = $currentQuestion;
    return $questions;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $subject = $data['subject'] ?? 'General Knowledge';
    $level = $data['level'] ?? 'Easy';
    $numQuestions = $data['numQuestions'] ?? 5;

    $questions = fetchQuestions($subject, $level, $numQuestions);
    echo json_encode(['questions' => $questions]);
    exit;
}
?>
