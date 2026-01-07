<?php
// Habilita CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

// Responde requisições OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$cpf = $_POST['cpf'] ?? '';

$cpf = preg_replace('/\D/', '', $cpf);

if (strlen($cpf) !== 11) {
    echo json_encode([
        'success' => false,
        'error' => 'CPF inválido'
    ]);
    exit;
}

$url = "https://api.arkz.tech/api/cpf/paullylindo/{$cpf}";

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 15,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if (!$response || $httpCode !== 200) {
    echo json_encode([
        'success' => false,
        'error' => 'Erro na consulta do CPF'
    ]);
    exit;
}

$data = json_decode($response, true);

if (!isset($data['cpf'])) {
    echo json_encode([
        'success' => false,
        'error' => 'CPF não encontrado'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'data' => [
        'cpf' => $data['cpfformatado'] ?? $data['cpf'],
        'nome' => $data['nome'] ?? '',
        'nascimento' => $data['nascimento'] ?? '',
        'mae' => trim($data['mae'] ?? '')
    ]
]);