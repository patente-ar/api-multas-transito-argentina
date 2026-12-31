import crypto from "node:crypto";

export function verifyPatenteWebhook({
  rawBody,
  timestamp,
  signatureHeader,
  secret,
  toleranceSeconds = 300,
  nowSeconds = Math.floor(Date.now() / 1000),
}) {
  if (
    !Buffer.isBuffer(rawBody)
    || typeof timestamp !== "string"
    || typeof signatureHeader !== "string"
    || typeof secret !== "string"
    || secret.length === 0
    || !Number.isInteger(toleranceSeconds)
    || toleranceSeconds < 0
    || !Number.isSafeInteger(nowSeconds)
  ) return false;

  if (!/^[0-9]{1,16}$/.test(timestamp)) return false;
  const timestampSeconds = Number(timestamp);
  if (
    !Number.isSafeInteger(timestampSeconds)
    || Math.abs(nowSeconds - timestampSeconds) > toleranceSeconds
  ) return false;

  const signatureMatch = /^v2=([0-9a-f]{64})$/.exec(signatureHeader);
  if (!signatureMatch) return false;

  const expected = crypto
    .createHmac("sha256", secret)
    .update(Buffer.from(timestamp + ".", "ascii"))
    .update(rawBody)
    .digest();
  const received = Buffer.from(signatureMatch[1], "hex");
  return crypto.timingSafeEqual(expected, received);
}
