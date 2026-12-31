#!/usr/bin/env python3
import hashlib
import hmac
import re
import time


SIGNATURE_V2_RE = re.compile(r"\Av2=([0-9a-f]{64})\Z", re.ASCII)
TIMESTAMP_RE = re.compile(r"\A[0-9]{1,16}\Z", re.ASCII)


def verify_patente_webhook(
    raw_body: bytes,
    timestamp: str,
    signature_header: str,
    secret: str,
    tolerance_seconds: int = 300,
    now_seconds: int | None = None,
) -> bool:
    if (
        not isinstance(raw_body, bytes)
        or not isinstance(timestamp, str)
        or not isinstance(signature_header, str)
        or not isinstance(secret, str)
        or not secret
        or not isinstance(tolerance_seconds, int)
        or tolerance_seconds < 0
    ):
        return False

    if TIMESTAMP_RE.fullmatch(timestamp) is None:
        return False
    timestamp_seconds = int(timestamp)
    effective_now = int(time.time()) if now_seconds is None else now_seconds
    if not isinstance(effective_now, int):
        return False

    if abs(effective_now - timestamp_seconds) > tolerance_seconds:
        return False

    signature_match = SIGNATURE_V2_RE.fullmatch(signature_header)
    if signature_match is None:
        return False

    signed_payload = timestamp.encode("ascii") + b"." + raw_body
    expected = hmac.new(secret.encode("utf-8"), signed_payload, hashlib.sha256).hexdigest()
    return hmac.compare_digest(expected, signature_match.group(1))
