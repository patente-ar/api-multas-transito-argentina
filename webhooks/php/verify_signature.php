<?php
declare(strict_types=1);

function verifyPatenteWebhook(
    string $rawBody,
    ?string $timestamp,
    ?string $signatureHeader,
    string $secret,
    int $toleranceSeconds = 300,
    ?int $nowSeconds = null
): bool {
    if (
        $timestamp === null
        || $signatureHeader === null
        || $secret === ''
        || $toleranceSeconds < 0
        || preg_match('/\\A[0-9]{1,16}\\z/D', $timestamp) !== 1
    ) {
        return false;
    }

    $timestampSeconds = (int) $timestamp;
    $effectiveNow = $nowSeconds ?? time();
    if (abs($effectiveNow - $timestampSeconds) > $toleranceSeconds) {
        return false;
    }

    if (preg_match('/\\Av2=([0-9a-f]{64})\\z/D', $signatureHeader, $signatureMatch) !== 1) {
        return false;
    }

    $expected = hash_hmac('sha256', $timestamp . '.' . $rawBody, $secret);
    return hash_equals($expected, $signatureMatch[1]);
}
