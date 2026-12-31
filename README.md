# API de multas de transito en Argentina

[![Docs](https://img.shields.io/badge/docs-patente.ar-0A66C2)](https://patente.ar/api-multas)
[![Playground](https://img.shields.io/badge/playground-probar%20API-7C3AED)](https://patente.ar/desarrolladores/api?tab=playground)
[![Jurisdicciones](https://img.shields.io/badge/jurisdicciones-113-0F766E)](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
[![OpenAPI](https://img.shields.io/badge/OpenAPI-3.1-16A34A)](./openapi/openapi.yaml)
[![Webhooks](https://img.shields.io/badge/webhooks-HMAC%20SHA--256-7C3AED)](#webhooks)
[![Examples](https://img.shields.io/badge/examples-curl%20%7C%20Node.js%20%7C%20Python-F97316)](#inicio-rapido)
[![License: MIT](https://img.shields.io/badge/license-MIT-yellow.svg)](./LICENSE)

> Conecta consultas de infracciones por patente a CRMs, ERPs, sistemas de scoring, portales de flota y validaciones preoperativas sin construir scrapers propios.

Este repo no es un SDK ni un wrapper instalable. Es un kit publico de integracion para equipos que quieren evaluar la API de patente.ar antes de conectarla a un CRM, ERP, backoffice, marketplace, seguro o flujo de flota.

**patente.ar** centraliza APIs vehiculares para Argentina: consultas por patente o VIN, procesamiento asincronico, trazabilidad por request y documentacion pensada para equipos de producto, datos y operaciones.

## Que resuelve

- 113 jurisdicciones publicadas en patente.ar para busquedas de multas por patente.
- Endpoint unico con API key por producto, idempotencia y trazabilidad.
- Webhook firmado para flujos asincronicos y auditoria por request.

## Lo que trae

| Pieza | Para que sirve |
| --- | --- |
| `README.md` | Guia comercial y tecnica para integrar API multas Argentina. |
| `openapi/openapi.yaml` | Contrato OpenAPI 3.1 para documentacion, SDKs o pruebas. |
| `examples/curl/consulta.sh` | Prueba rapida desde terminal. |
| `examples/node/consulta.mjs` | Ejemplo Node.js con `fetch`. |
| `examples/python/consulta.py` | Ejemplo Python sin dependencias externas. |
| `webhooks/*` | Verificadores HMAC SHA-256 y vector funcional compartido para Node.js, Python y PHP. |
| `.github/workflows/validate.yml` | Validacion de sintaxis y contrato criptografico de los ejemplos. |

## Endpoint

```text
POST https://api.patente.ar/v1/consultas
GET  https://api.patente.ar/v1/consultas/{requestId}
```

El producto queda definido por la API key emitida para `infracciones`. No hace falta inventar rutas como `/v1/multas` o `/v1/vtv`: se crea la consulta con `POST /v1/consultas` y se consulta su estado con `GET /v1/consultas/{requestId}`.

## Para que sirve

- Scoring vehicular.
- Flotas.
- Seguros.
- Marketplaces.
- Gestorias.

## Inicio rapido

1. Pedir una API key desde [patente.ar](https://patente.ar/api-multas).
2. Copiar `.env.example` como `.env`.
3. Ejecutar un ejemplo:

```bash
export PATENTE_API_KEY="pa_live_xxx"
./examples/curl/consulta.sh
node examples/node/consulta.mjs
python3 examples/python/consulta.py
```

HTTP `202 Accepted` confirma un solo request del proveedor. El resultado final se obtiene por GET o por el webhook opcional.

## Activar API y probar en Playground

Para probar API multas Argentina sin armar un backend desde cero, crea una cuenta en patente.ar, pedi habilitar la API `infracciones` y usa el Playground para ejecutar requests con API keys, payloads de ejemplo, idempotencia, webhooks y logs.

| Paso | Link | Que hacer |
| --- | --- | --- |
| 1 | [Crear cuenta en patente.ar](https://patente.ar/registro) | Registrar la cuenta de empresa o equipo que va a consumir la API. |
| 2 | [Pedir habilitacion de la API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones) | Solicitar que activen el producto `infracciones` y el esquema de creditos. |
| 3 | [Abrir el Playground](https://patente.ar/desarrolladores/api?tab=playground) | Probar payloads reales de integracion, revisar respuestas y validar webhooks sin publicar credenciales. |
| 4 | [Pasar a produccion](https://patente.ar/api-multas) | Configurar API keys, webhook firmado, idempotencia y trazabilidad por `requestId`. |

El Playground requiere iniciar sesion y tener el modulo API habilitado para la cuenta. Si todavia no aparece, pedi la habilitacion desde el link anterior.


## Request

```http
POST /v1/consultas HTTP/1.1
Host: api.patente.ar
Authorization: Bearer pa_live_xxx
Content-Type: application/json
Idempotency-Key: orden-externa-001
x-token: orden-externa-001
```

```json
{
  "patente": [
    "LNM632"
  ]
}
```

La API key se envia en `Authorization: Bearer <api-key>`. `Idempotency-Key` es obligatoria (hasta 160 caracteres, sin saltos de linea): conserva la misma clave, payload y x-token al reintentar. Una clave nueva representa otra consulta y puede volver a consumir creditos.

Admite hasta 1500 identificadores unicos normalizados por consulta. Se envia un unico lote al proveedor, sin dividirlo por patente o VIN; todo el lote comparte un solo requestId. Un lote mayor se rechaza completo antes del despacho. En infracciones, el cliente envia unicamente patente y Patente.ar define la cobertura.

## Response aceptada

HTTP `202 Accepted` confirma que el proveedor acepto la consulta y devuelve exactamente estos tres campos:

```json
{
  "status": "accepted",
  "requestId": "req_01HZX...",
  "executionUnits": 1
}
```

`requestId` es el ID real devuelto por el proveedor y se trata como un valor opaco. `executionUnits` cuenta las unidades de ejecucion; no es el importe de creditos. No se devuelven `accepted` ni `responses`. Ante HTTP `503 PROVIDER_ACCEPTANCE_UNKNOWN`, espera los 5 segundos de `Retry-After` y conserva la misma Idempotency-Key y el mismo payload: el reintento concilia la operacion sin volver a enviarla al proveedor. `PROVIDER_ACCEPTANCE_EXPIRED` indica que vencio la conciliacion sin ID confirmado; esa clave tampoco relanza la consulta. Revisa el caso antes de iniciar otra operacion. El cierre sin respuesta llega a las 24 horas mas 5 minutos de gracia; AUBASA conserva 90 minutos y una reserva de 105 minutos. Un callback posterior al cierre no reabre la consulta ni vuelve a liquidar creditos. `PROVIDER_IDENTITY_CONFLICT` devuelve HTTP 503 no reintentable cuando las confirmaciones traen IDs contradictorios; requiere revision y no autoriza otro envio. Los requests historicos conservan su contrato original.

## Consultar estado

Si el webhook no llega o necesitas conciliar una consulta, usa el `requestId` de la respuesta y la misma API key Bearer que creo el request:

```http
GET /v1/consultas/req_01HZX... HTTP/1.1
Host: api.patente.ar
Authorization: Bearer pa_live_xxx
```

GET devuelve el mismo envelope final que el webhook. Mientras procesa, status es processing y results es null. La misma Bearer key es obligatoria; los requests historicos conservan su contrato original.

## Seguir y recuperar una consulta

Mientras el lote se procesa, `progreso` devuelve el avance y los CSV con lo obtenido hasta el momento. No consume creditos:

```bash
curl --fail-with-body \
  -H 'Authorization: Bearer pa_live_xxx' \
  https://api.patente.ar/v1/consultas/req_01HZX.../progreso
```

`partialResults` es null hasta el primer archivo, que se renueva como maximo cada 15 minutos. `partialResults.error` lista las consultas con error y las que siguen en curso. Una patente ausente del CSV parcial no esta libre de infracciones: esperar el resultado final.

Una consulta terminada se vuelve a bajar con `GET /v1/consultas/{requestId}`. Si quedo `failed`, `recuperar` trae lo obtenido sin volver a escanear y sin consumir creditos:

```bash
curl --fail-with-body -X POST \
  -H 'Authorization: Bearer pa_live_xxx' \
  https://api.patente.ar/v1/consultas/req_01HZX.../recuperar
```

HTTP 200 trae el resultado final; 202 indica que sigue en proceso. Si no hay resultado para traer responde 409 o 410. El resultado se conserva alrededor de 7 dias.


## Cobertura en GitHub Pages

El repo mantiene 113 paginas por jurisdiccion con contexto local, fuente informativa, canales oficiales y notas de integracion. El README queda corto; la cobertura completa vive en GitHub Pages y en el sitemap publico.

- Indice completo: [jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- Sitemap: [sitemap.xml](https://patente-ar.github.io/api-multas-transito-argentina/sitemap.xml)
- Pagina comercial: [API multas en patente.ar](https://patente.ar/api-multas)

Ejemplos:

- [Alcira Gigena](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/multas-en-alcira-gigena/) - [consulta web](https://patente.ar/multas-en-alcira-gigena)
- [Almirante Brown](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/multas-en-almirante-brown/) - [consulta web](https://patente.ar/multas-en-almirante-brown)
- [Alpa Corral](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/multas-en-alpa-corral/) - [consulta web](https://patente.ar/multas-en-alpa-corral)
- [Alta Gracia](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/multas-en-alta-gracia/) - [consulta web](https://patente.ar/multas-en-alta-gracia)
- [Arias](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/multas-en-arias/) - [consulta web](https://patente.ar/multas-en-arias)
- [Avellaneda](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/multas-en-avellaneda/) - [consulta web](https://patente.ar/multas-en-avellaneda)
- [Bahía Blanca](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/multas-en-bahia-blanca/) - [consulta web](https://patente.ar/multas-en-bahia-blanca)
- [Berisso](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/multas-en-berisso/) - [consulta web](https://patente.ar/multas-en-berisso)
- [Bonpland](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/multas-en-bonpland/) - [consulta web](https://patente.ar/multas-en-bonpland)
- [CABA](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/multas-en-caba/) - [consulta web](https://patente.ar/multas-en-caba)
- [Caminos de las Sierras](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/multas-en-caminos-de-las-sierras/) - [consulta web](https://patente.ar/multas-en-caminos-de-las-sierras)
- [Canals](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/multas-en-canals/) - [consulta web](https://patente.ar/multas-en-canals)


## Webhooks

Cuando el resultado esta disponible, patente.ar puede enviar un `POST` al webhook configurado para la API key.

El resultado final de GET y del webhook es el mismo envelope con `api`, `requestId`, `timestamp`, `status` y `results`. `api` contiene el slug canonico `infracciones`. Un resultado parcial puede incluir `providerStatus`; un fallo puede incluir `error`. Mientras procesa, GET devuelve `status: processing` y `results: null`.

```json
{
  "api": "infracciones",
  "requestId": "req_01HZX...",
  "timestamp": "2026-09-18T12:05:00.000Z",
  "status": "completed",
  "results": {
    "csv": "https://drive.patente.ar/multas/req_01HZX/resultados.csv",
    "xlsx": "https://drive.patente.ar/multas/req_01HZX/resultados.xlsx",
    "error": "https://drive.patente.ar/multas/req_01HZX/errores.csv",
    "zips": [
      "https://drive.patente.ar/multas/req_01HZX/actas-part-0001.zip",
      "https://drive.patente.ar/multas/req_01HZX/actas-part-0002.zip"
    ],
    "jurisdictions": "caba;pba;santa_fe",
    "credits_used": 3,
    "credits_left": 148
  }
}
```

El lote conserva los archivos consolidados originales del proveedor. No se separan ni recombinan por identificador y no se genera un archivo que no exista en origen. Los reintentos del webhook conservan el body final persistido; los registros historicos conservan su version.

| Campo | Tipo | Semantica |
| --- | --- | --- |
| `csv` | `string \| null` | URL raw del CSV consolidado, o null si no se genero. |
| `xlsx` | `string \| null` | URL raw del XLSX consolidado, o null si no se genero. |
| `error` | `string \| null` | URL raw del CSV de errores, o null si no se genero. |
| `zips` | `string[]` | Todas las URLs raw de ZIP, en su orden original; [] cuando no hay archivos. No existe zip singular. |
| `jurisdictions` | `string` | Slugs exactos consultados, unidos por punto y coma. |
| `credits_used` | `number` | Creditos de gestion consumidos en Patente.ar. |
| `credits_left` | `number \| null` | Saldo local luego de liquidar; null si no hay snapshot. |

Las URLs son valores opacos: no las reconstruyas ni modifiques. Un resultado parcial conserva los archivos disponibles.

### Para que sirve la firma HMAC v2

La API key `pa_live_...` autentica las consultas que tu sistema envia a patente.ar. El secreto `whsec_...` tiene otra funcion: permite que tu backend compruebe que un webhook fue firmado por patente.ar y que el body no fue modificado. HMAC no cifra el payload.

El secreto `whsec_...` vive unicamente en el backend receptor o en su secret manager. **No va en Postman, en frontend, en repositorios ni en logs.** Una coleccion de Postman solo necesita la API key Bearer para enviar consultas; Postman no recibe el webhook.

Patente.ar firma exactamente:

```text
signed_payload = x-patente-timestamp + "." + raw_body
signature      = HMAC-SHA256(webhook_secret, signed_payload)
header         = "v2=" + lowercase_hex(signature)
```

El header `x-patente-timestamp` contiene epoch segundos del intento de entrega. No lo confundas con el campo ISO `timestamp` del JSON, que representa la finalizacion del resultado y puede ser mucho mas antiguo.

Headers enviados:

| Header | Uso |
| --- | --- |
| `x-patente-timestamp` | Epoch segundos incluido en el HMAC. |
| `x-patente-signature-v2` | Firma actual con formato exacto `v2=<64 hex minusculas>`. |
| `x-patente-signature-v2-previous` | Firma con el secreto anterior durante una rotacion, si aplica. |
| `x-patente-request-id` | Copia de `body.requestId`; hay que exigir que ambos coincidan. |
| `x-patente-api-key` | Prefijo publico de la key, nunca la credencial Bearer completa. |
| `x-token` | Correlacion opcional copiada de la consulta original. |

Solo el timestamp del header y el body crudo estan cubiertos por el HMAC. `x-patente-request-id`, `x-patente-api-key` y `x-token` son metadata: no los uses como autoridad sin validar primero la firma. El request ID confiable es el que queda dentro del body firmado.

### Orden de verificacion

1. Captura los bytes exactos del body antes de cualquier parser JSON. En Express usa `express.raw({ type: "application/json" })` antes de `express.json()`; en FastAPI usa `await request.body()`; en PHP usa `file_get_contents("php://input")`.
2. Exige un timestamp decimal y rechaza entregas fuera de una tolerancia de +/- 300 segundos.
3. Exige el formato exacto `^v2=([0-9a-f]{64})$`. No aceptes `v1=`, firmas sin prefijo, mayusculas ni caracteres extra.
4. Calcula HMAC-SHA256 sobre `timestamp + "." + raw_body` sin parsear, reserializar, normalizar espacios ni cambiar encoding.
5. Compara el digest en tiempo constante.
6. Recién entonces parsea JSON y exige que `body.requestId` coincida con `x-patente-request-id`.

Una diferencia de espacios, saltos de linea u orden de claves cambia la firma. Conserva siempre el body crudo que recibio el servidor.

### Replay y deduplicacion

La ventana temporal evita replays antiguos, pero una entrega valida todavia puede repetirse dentro de esos 300 segundos o por un retry posterior con otra firma. La firma y el timestamp cambian entre intentos; no sirven como clave de deduplicacion.

Despues de validar HMAC, crea una identidad estable con la key local que hizo match, el `body.requestId` firmado y el hash del body, por ejemplo:

```text
dedupe_key = SHA-256(local_key_id + "\0" + body.requestId + "\0" + SHA-256(raw_body))
```

Registra esa identidad y encola el trabajo de forma atomica. Responde 2xx solo despues de una aceptacion durable; si ya fue procesada, la misma entrega debe volver a responder 200/204 sin repetir efectos. Si no pudiste persistirla, responde 5xx para permitir el retry.

### Rotacion del secreto

Durante la ventana de rotacion valida uno de estos pares exactos:

- `x-patente-signature-v2` con el secreto nuevo/actual.
- `x-patente-signature-v2-previous` con el secreto anterior.

No mezcles headers y secretos indistintamente. Guarda ambos secretos en el backend durante la transicion y elimina el anterior al vencer la ventana. El secreto no debe registrarse ni incluirse en respuestas, errores o telemetria.

### Ejemplos ejecutables

- [Node.js](./webhooks/node/verify-signature.mjs)
- [Python](./webhooks/python/verify_signature.py)
- [PHP](./webhooks/php/verify_signature.php)
- [Vector HMAC compartido](./webhooks/test-vector.json)

Los tests de los tres lenguajes cubren el vector valido y rechazan body o timestamp modificados, secreto incorrecto, firma vencida, prefijo `v1=`, firma desnuda, mayusculas y sufijos o longitudes invalidas.

## Checklist de produccion

- Usar `Idempotency-Key` en todos los reintentos.
- Guardar `requestId` y `x-token` para conciliacion.
- Usar `GET /v1/consultas/{requestId}` como fallback cuando el webhook no llega.
- Validar el raw body con `x-patente-signature-v2` antes de parsear o procesar webhooks.
- Deduplicar efectos con el `requestId` del body firmado y un hash del raw body.
- Reintentar `429` y errores temporales con backoff.
- No registrar API keys, webhook secrets ni payloads sensibles en logs.

## Errores frecuentes

| Codigo | Causa | Accion |
| --- | --- | --- |
| 401 | API key ausente, revocada o invalida | Rotar o revisar la key en patente.ar |
| 402 | Creditos insuficientes | Cargar saldo o cambiar el producto contratado |
| 409 | Idempotency-Key reutilizada con otro payload o x-token | Reintentar con los datos originales; usar otra clave solo para una consulta nueva |
| 400 | Payload fuera de contrato, mas de 1500 identificadores o Idempotency-Key ausente | Corregir antes de enviar |
| 429 | Rate limit | Reintentar con backoff |
| 503 | PROVIDER_ACCEPTANCE_UNKNOWN | Conservar la misma clave y payload; el reintento no redispara al proveedor |
| 503 | PROVIDER_ACCEPTANCE_EXPIRED | Conciliacion vencida; revisar antes de crear otra operacion |
| 503 | PROVIDER_IDENTITY_CONFLICT | IDs contradictorios; no reintentar automaticamente ni enviar otra consulta |

## Links

- Producto: [https://patente.ar/api-multas](https://patente.ar/api-multas)
- Crear cuenta: [https://patente.ar/registro](https://patente.ar/registro)
- Habilitar API: [https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- Playground: [https://patente.ar/desarrolladores/api?tab=playground](https://patente.ar/desarrolladores/api?tab=playground)
- Patente.ar: [https://patente.ar](https://patente.ar)
- Documentacion OpenAPI: [openapi/openapi.yaml](./openapi/openapi.yaml)

## Licencia

MIT. Este repositorio contiene ejemplos de integracion; no incluye credenciales ni codigo backend de patente.ar.
