---
title: "API multas en Santa Cruz por patente"
description: "Documentacion para integrar consulta de multas de transito en Santa Cruz por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-santa-cruz/
---

# API multas en Santa Cruz por patente

Cómo identificar al organismo que labró una multa en Santa Cruz, averiguar el importe y presentar un descargo.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-santa-cruz`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-santa-cruz`.

## Resumen local

Cómo consultar y pagar multas de tránsito en Santa Cruz: Juzgado Provincial Administrativo de Infracciones de Tránsito (Ley 3935), en implementación.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Santa Cruz |
| Pagina publica | [patente.ar/multas-en-santa-cruz](https://patente.ar/multas-en-santa-cruz) |
| Slug publico | multas-en-santa-cruz |
| Referencia de integracion | infracciones-santa-cruz |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Juzgado Provincial Administrativo de Infracciones de Tránsito |
| Host oficial | noticias.santacruz.gob.ar |

## Endpoint API

```text
POST https://api.patente.ar/v1/consultas
```

El producto queda definido por la API key emitida para `infracciones`. Para pruebas, usa el contrato OpenAPI del repo y evita guardar credenciales o respuestas reales en logs.

## Request de ejemplo

```http
POST /v1/consultas HTTP/1.1
Host: api.patente.ar
Authorization: Bearer pa_live_xxx
Content-Type: application/json
Idempotency-Key: multas-en-santa-cruz-demo-001
x-token: orden-externa-001
```

```json
{
  "patente": [
    "AB123CD"
  ]
}
```

## Que datos puede integrar

- Búsqueda por dominio en las fuentes habilitadas
- Jurisdicción declarada para Santa Cruz y provincia asociada
- Organismo o autoridad que interviene en la infracción cuando el proveedor lo devuelve
- Fecha, motivo, estado y monto informado cuando la jurisdicción lo devuelve
- Canales oficiales publicados por la jurisdicción consultada

La disponibilidad efectiva por API puede depender del contrato, la fuente activa, el estado operativo del organismo y el flujo asincronico configurado para la cuenta.


## Fuente local y canales oficiales

- Organismo o fuente informativa: Juzgado Provincial Administrativo de Infracciones de Tránsito
- Sitio oficial: [noticias.santacruz.gob.ar](https://noticias.santacruz.gob.ar/organismos/gobernacion/vidal-encabezo-historica-entrega-de-flota-de-vehiculos-y-equipamiento-para-la-policia-de-santa-cruz)


## Contexto del organismo

La Ley Provincial 3935 creó el Juzgado Provincial Administrativo de Infracciones de Tránsito, que juzga las infracciones en rutas provinciales y nacionales que antes tramitaban los juzgados de paz. Según el Gobierno de Santa Cruz, su decreto reglamentario se firmó en julio de 2026, sus autoridades se presentaron el 11/11/2026 y la implementación es progresiva, con sedes previstas en Caleta Olivia, Puerto San Julián y Río Gallegos. Todavía no publica domicilios, horarios ni teléfonos.


## Pago online

No se confirmó un portal oficial único de pago online para todas las multas de Santa Cruz. Si existe liquidación digital, usá únicamente el enlace publicado por el Juzgado Provincial Administrativo de Infracciones de Tránsito de Santa Cruz, SINAI o el organismo emisor del acta.


## Pago presencial

La fuente oficial consultada no publica en forma suficiente un punto presencial único para todas las actas de Santa Cruz. Presentate solo ante el canal indicado por el Juzgado Provincial Administrativo de Infracciones de Tránsito de Santa Cruz o por la notificación recibida, con dominio, DNI y número de acta.


## Pago voluntario o descuento

El pago voluntario o descuento por pronto pago depende de la liquidación oficial, la fecha de notificación y la normativa aplicable al acta concreta.


## Descargo

Si considerás que una multa en Santa Cruz fue mal labrada o tenés documentación para impugnarla, presentá el descargo por el canal oficial del Juzgado Provincial Administrativo de Infracciones de Tránsito de Santa Cruz o por el medio indicado en la notificación.


## Pasos de descargo

- **Identificá el acta:** Reuní número de acta, dominio, fecha de infracción y organismo emisor.
- **Prepará la documentación:** Tené a mano DNI, licencia, cédula o título del vehículo y la prueba que respalde tu presentación.
- **Presentá el descargo:** Usá el canal oficial publicado por el Juzgado Provincial Administrativo de Infracciones de Tránsito de Santa Cruz o el que indique la notificación recibida.
- **Seguimiento:** Guardá constancia de la presentación y consultá el estado por número de expediente, acta o dominio.


## Plazos

Los plazos para pagar, adherir a pago voluntario o presentar descargo en Santa Cruz dependen de la notificación y de la normativa aplicable a la autoridad que emitió el acta. Usá siempre el plazo que figure en la liquidación oficial.


## Plazos operativos

- **Pago voluntario:** Si la autoridad lo habilita, el vencimiento y descuento aparecen en la liquidación oficial.
- **Descargo:** El plazo corre desde la notificación del acta o desde la fecha indicada por el organismo emisor.
- **Prescripción:** La prescripción depende del tipo de falta y de la normativa nacional, provincial o municipal aplicable.


## Rutas, controles y SINAI

Si la infracción fue labrada en rutas nacionales, provinciales o por una autoridad distinta al Juzgado Provincial Administrativo de Infracciones de Tránsito de Santa Cruz, puede no tramitarse por el canal local de Santa Cruz. En esos casos conviene consultar SINAI o el organismo emisor que figure en el acta. Referencia nacional: [SINAI](https://consultainfracciones.seguridadvial.gob.ar).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales o nacionales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo vinculado a Santa Cruz, consultá multas pendientes antes de cerrar la operación. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas pendientes pueden aparecer al transferir el vehículo
- El comprador puede recibir una deuda que no estaba contemplada en el precio
- Consultar la patente antes de firmar evita costos y demoras administrativas


## Consulta web usada como referencia

- **Identificá el acta:** Buscá el dominio, el número de acta y el organismo emisor en la notificación.
- **Revisá las fuentes disponibles:** Al ingresar una patente, el informe muestra las actas que devuelven las fuentes disponibles. Un resultado vacío no acredita libre deuda.
- **Revisá el detalle:** Compará el dominio, el lugar, la fecha y el organismo emisor con los datos de tu notificación.
- **Usá el canal oficial:** Para pagar, pedir una liquidación o presentar descargo, verificá siempre el canal oficial publicado por el Juzgado Provincial Administrativo de Infracciones de Tránsito de Santa Cruz.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Zonas y jurisdicciones de Santa Cruz

Esta guía aplica para infracciones informadas por organismos de alcance provincial

- Capital y localidades de Santa Cruz
- Rutas provinciales de Santa Cruz
- Controles urbanos dentro de Santa Cruz
- Accesos y travesías urbanas
- Jurisdicciones adheridas o informadas por el organismo emisor


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Río Gallegos por patente](https://patente.ar/multas-en-rio-gallegos)
- [Consultar multas en Alcira Gigena por patente](https://patente.ar/multas-en-alcira-gigena)
- [Consultar multas en Alpa Corral por patente](https://patente.ar/multas-en-alpa-corral)
- [Consultar multas en Alta Gracia por patente](https://patente.ar/multas-en-alta-gracia)
- [Consultar multas en Arias por patente](https://patente.ar/multas-en-arias)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en Santa Cruz por patente?

Consultá al organismo que figura en la notificación con el dominio y, si lo tenés, el número de acta. Un informe sin resultados no descarta multas en Santa Cruz.

### ¿Qué organismo gestiona las multas en Santa Cruz?

La Ley Provincial 3935 creó el Juzgado Provincial Administrativo de Infracciones de Tránsito, que juzga las infracciones en rutas provinciales y nacionales que antes tramitaban los juzgados de paz. El organismo emisor figura en el acta: las infracciones de un municipio o de controles nacionales pueden corresponder a otra autoridad o a SINAI.

### ¿Puedo pagar multas de Santa Cruz online?

Usá solo canales oficiales publicados por el Juzgado Provincial Administrativo de Infracciones de Tránsito de Santa Cruz, SINAI o el organismo que figure en el acta.

## Probar Santa Cruz en Playground

Para validar una consulta de multas en Santa Cruz, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Santa Cruz](https://patente.ar/multas-en-santa-cruz)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
