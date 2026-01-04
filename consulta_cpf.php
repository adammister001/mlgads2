<?php
header('Content-Type: application/json');

$cpf = $_POST['cpf'] ?? '';

$cpf = preg_replace('/\D/', '', $cpf);

if (strlen($cpf) !== 11) {
    echo json_encode([
        'success' => false,
        'error' => 'CPF inválido'
    ]);
    exit;
}

$token = '261207b9-0ec2-468a-ac04-f9d38a51da88';
$url = "https://api.amnesiatecnologia.rocks/?token={$token}&cpf={$cpf}";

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

if (!isset($data['DADOS']['cpf'])) {
    echo json_encode([
        'success' => false,
        'error' => 'CPF não encontrado'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'data' => [
        'cpf' => $data['DADOS']['cpf'],
        'nome' => $data['DADOS']['nome'] ?? '',
        'nascimento' => $data['DADOS']['data_nascimento'] ?? '',
        'sexo' => $data['DADOS']['sexo'] ?? ''
    ]
]);
