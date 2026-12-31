import assert from "node:assert/strict";
import { readFileSync } from "node:fs";
import { verifyPatenteWebhook } from "./verify-signature.mjs";

const vector = JSON.parse(
  readFileSync(new URL("../test-vector.json", import.meta.url), "utf8"),
);
const rawBody = Buffer.from(vector.rawBody, "utf8");
const base = {
  rawBody,
  timestamp: vector.timestamp,
  signatureHeader: vector.signatureHeader,
  secret: vector.secret,
  toleranceSeconds: vector.toleranceSeconds,
  nowSeconds: vector.nowSeconds,
};

assert.equal(verifyPatenteWebhook(base), true, "accepts the shared valid vector");
assert.equal(verifyPatenteWebhook({ ...base, nowSeconds: vector.nowSeconds + 300 }), true);
assert.equal(verifyPatenteWebhook({ ...base, nowSeconds: vector.nowSeconds - 300 }), true);
assert.equal(
  verifyPatenteWebhook({ ...base, rawBody: Buffer.concat([rawBody, Buffer.from("\n")]) }),
  false,
  "rejects any raw-body byte change",
);
assert.equal(verifyPatenteWebhook({ ...base, timestamp: vector.timestamp + ".0" }), false);
assert.equal(
  verifyPatenteWebhook({ ...base, timestamp: String(Number(vector.timestamp) + 1) }),
  false,
  "rejects a fresh but unsigned timestamp change",
);
assert.equal(verifyPatenteWebhook({ ...base, secret: vector.secret + "-wrong" }), false);
assert.equal(verifyPatenteWebhook({ ...base, nowSeconds: vector.nowSeconds + 301 }), false);
assert.equal(verifyPatenteWebhook({ ...base, nowSeconds: vector.nowSeconds - 301 }), false);
assert.equal(verifyPatenteWebhook({ ...base, rawBody: vector.rawBody }), false);
assert.equal(verifyPatenteWebhook({ ...base, toleranceSeconds: -1 }), false);

for (const signatureHeader of [
  "v1=" + vector.digest,
  vector.digest,
  "V2=" + vector.digest.toUpperCase(),
  "v2=" + vector.digest.slice(0, -1),
  "v2=" + vector.digest + "0",
  "v2=" + vector.digest + "zz",
]) {
  assert.equal(
    verifyPatenteWebhook({ ...base, signatureHeader }),
    false,
    "rejects malformed signature header: " + signatureHeader,
  );
}

console.log("Node webhook HMAC vectors: ok");
