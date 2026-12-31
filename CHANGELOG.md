# Changelog

## 3.0.0 - 2026-09-18

- One provider request and one real requestId per logical consultation.
- Exact HTTP 202 acknowledgement: status, requestId, executionUnits.
- Mandatory Idempotency-Key, retained after uncertain acceptance (503).
- Up to 1500 identifiers for supported batch products.
- GET and webhook share the final envelope and preserve all original artifacts.
- Existing requests retain their original contract.
- Added 2026-12-28: `GET /v1/consultas/{requestId}/progreso`, progress and partial CSV files while a batch is running.
- Added 2026-12-28: `POST /v1/consultas/{requestId}/recuperar`, recover the result of a failed request.

## 2.0.0 - 2026-08-12

- Documented multi-plate requests and their HTTP 202 acknowledgement.
- New v2 `results` shape for webhooks and `GET /v1/consultas/{requestId}`: `error`, `zips`, `jurisdictions`, `credits_used` and `credits_left` replace the singular `zip` field.
- Every API key receives the documented v2 shape.
- Retries preserve the body persisted for the original delivery.
- `credits_left` is never negative: a transiently negative balance is reported as `0`, matching the published `minimum: 0`.

## 1.0.0 - 2026-06-30

- Initial public API examples for infracciones.
