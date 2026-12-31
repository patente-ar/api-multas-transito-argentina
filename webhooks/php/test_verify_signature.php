<?php
declare(strict_types=1);

require __DIR__ . '/verify_signature.php';

$vector = json_decode(
    file_get_contents(__DIR__ . '/../test-vector.json'),
    true,
    512,
    JSON_THROW_ON_ERROR
);

function expectWebhookResult(bool $condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, "Assertion failed: " . $message . PHP_EOL);
        exit(1);
    }
}

function verifyVector(array $vector, array $overrides = []): bool
{
    $values = array_merge([
        'rawBody' => $vector['rawBody'],
        'timestamp' => $vector['timestamp'],
        'signatureHeader' => $vector['signatureHeader'],
        'secret' => $vector['secret'],
        'toleranceSeconds' => $vector['toleranceSeconds'],
        'nowSeconds' => $vector['nowSeconds'],
    ], $overrides);

    return verifyPatenteWebhook(
        $values['rawBody'],
        $values['timestamp'],
        $values['signatureHeader'],
        $values['secret'],
        $values['toleranceSeconds'],
        $values['nowSeconds']
    );
}

expectWebhookResult(verifyVector($vector), 'accepts the shared valid vector');
expectWebhookResult(verifyVector($vector, ['nowSeconds' => $vector['nowSeconds'] + 300]), 'accepts +300 seconds');
expectWebhookResult(verifyVector($vector, ['nowSeconds' => $vector['nowSeconds'] - 300]), 'accepts -300 seconds');
expectWebhookResult(!verifyVector($vector, ['rawBody' => $vector['rawBody'] . "\n"]), 'rejects body changes');
expectWebhookResult(!verifyVector($vector, ['timestamp' => $vector['timestamp'] . '.0']), 'rejects decimal timestamp');
expectWebhookResult(
    !verifyVector($vector, ['timestamp' => (string) ((int) $vector['timestamp'] + 1)]),
    'rejects a fresh but unsigned timestamp change'
);
expectWebhookResult(!verifyVector($vector, ['secret' => $vector['secret'] . '-wrong']), 'rejects wrong secret');
expectWebhookResult(!verifyVector($vector, ['nowSeconds' => $vector['nowSeconds'] + 301]), 'rejects stale timestamp');
expectWebhookResult(!verifyVector($vector, ['nowSeconds' => $vector['nowSeconds'] - 301]), 'rejects future timestamp');
expectWebhookResult(!verifyVector($vector, ['toleranceSeconds' => -1]), 'rejects negative tolerance');

foreach ([
    'v1=' . $vector['digest'],
    $vector['digest'],
    'V2=' . strtoupper($vector['digest']),
    'v2=' . substr($vector['digest'], 0, -1),
    'v2=' . $vector['digest'] . '0',
    'v2=' . $vector['digest'] . 'zz',
] as $signatureHeader) {
    expectWebhookResult(
        !verifyVector($vector, ['signatureHeader' => $signatureHeader]),
        'rejects malformed signature header: ' . $signatureHeader
    );
}

fwrite(STDOUT, "PHP webhook HMAC vectors: ok" . PHP_EOL);
