<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

echo json_encode([
    'access_token' => '5cd7055fc483d76e21915f797ca67584',
    'token_type'   => 'Bearer',
    'expires_in'   => 3600
], JSON_PRETTY_PRINT);
