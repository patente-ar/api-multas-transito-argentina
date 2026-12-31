#!/usr/bin/env python3
import json
from pathlib import Path

from verify_signature import verify_patente_webhook


vector = json.loads((Path(__file__).parent.parent / "test-vector.json").read_text(encoding="utf-8"))
raw_body = vector["rawBody"].encode("utf-8")
base = {
    "raw_body": raw_body,
    "timestamp": vector["timestamp"],
    "signature_header": vector["signatureHeader"],
    "secret": vector["secret"],
    "tolerance_seconds": vector["toleranceSeconds"],
    "now_seconds": vector["nowSeconds"],
}


def verify(**overrides: object) -> bool:
    values = {**base, **overrides}
    return verify_patente_webhook(**values)


assert verify(), "accepts the shared valid vector"
assert verify(now_seconds=vector["nowSeconds"] + 300)
assert verify(now_seconds=vector["nowSeconds"] - 300)
assert not verify(raw_body=raw_body + b"\n"), "rejects any raw-body byte change"
assert not verify(timestamp=vector["timestamp"] + ".0")
assert not verify(timestamp=str(int(vector["timestamp"]) + 1)), (
    "rejects a fresh but unsigned timestamp change"
)
assert not verify(secret=vector["secret"] + "-wrong")
assert not verify(now_seconds=vector["nowSeconds"] + 301)
assert not verify(now_seconds=vector["nowSeconds"] - 301)
assert not verify(raw_body=bytearray(raw_body))
assert not verify(tolerance_seconds=-1)

for signature_header in (
    "v1=" + vector["digest"],
    vector["digest"],
    "V2=" + vector["digest"].upper(),
    "v2=" + vector["digest"][:-1],
    "v2=" + vector["digest"] + "0",
    "v2=" + vector["digest"] + "zz",
):
    assert not verify(signature_header=signature_header), (
        "rejects malformed signature header: " + signature_header
    )

print("Python webhook HMAC vectors: ok")
