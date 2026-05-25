<?php
declare(strict_types=1);

function proxy_climate_chart(string $url): void
{
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTPHEADER => ['Accept: application/json'],
    ]);

    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        http_response_code(502);
        echo json_encode([
            'status' => 'error',
            'message' => 'Unable to reach climate service.',
            'details' => $curlError,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($httpCode >= 400) {
        http_response_code($httpCode);
        echo json_encode([
            'status' => 'error',
            'message' => 'Climate service returned an error.',
            'upstream_status' => $httpCode,
            'upstream_response' => json_decode($response, true) ?? $response,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $decoded = json_decode($response, true);
    if ($decoded === null && json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(502);
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid JSON from climate service.',
            'raw_response' => $response,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode($decoded, JSON_UNESCAPED_UNICODE);
}
?>
