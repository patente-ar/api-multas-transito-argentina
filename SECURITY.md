# Security

Do not commit API keys, webhook secrets, customer payloads, or production responses.

Report security issues through https://patente.ar/contacto.

Webhook verification examples enforce the exact v2 signature format, raw-body verification, a 300-second replay window and timing-safe comparison. Your application must additionally persist an idempotency identity before acknowledging a delivery so retries cannot repeat side effects.
