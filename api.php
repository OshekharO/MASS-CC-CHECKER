<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$raw = $_POST['number'] ?? '';
if (!is_string($raw)) {
    http_response_code(400);
    echo json_encode(['error' => 'Number is required']);
    exit;
}

$number = preg_replace('/[\s-]/', '', $raw);

if (!is_string($number) || $number === '' || !ctype_digit($number)) {
    http_response_code(400);
    echo json_encode(['error' => 'Use only digits, spaces, or hyphens']);
    exit;
}

$length = strlen($number);
if ($length < 12 || $length > 19) {
    http_response_code(400);
    echo json_encode(['error' => 'The test number must contain 12 to 19 digits']);
    exit;
}

function passesLuhn(string $number): bool
{
    $sum = 0;
    $double = false;

    for ($i = strlen($number) - 1; $i >= 0; $i--) {
        $digit = ord($number[$i]) - 48;
        if ($double) {
            $digit *= 2;
            if ($digit > 9) {
                $digit -= 9;
            }
        }
        $sum += $digit;
        $double = !$double;
    }

    return $sum % 10 === 0;
}

// Deliberately allow only well-known public payment test numbers.
$syntheticNumbers = [
    '4242424242424242',
    '4012888888881881',
    '5555555555554444',
    '378282246310005',
    '6011111111111117',
];

$luhnValid = passesLuhn($number);
$synthetic = $luhnValid && in_array($number, $syntheticNumbers, true);

echo json_encode([
    'luhnValid' => $luhnValid,
    'syntheticTestNumber' => $synthetic,
]);
