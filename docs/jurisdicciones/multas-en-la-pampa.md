---
title: "API multas en La Pampa por patente"
description: "Documentacion para integrar consulta de multas de transito en La Pampa por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-la-pampa/
---

# API multas en La Pampa por patente

Cómo identificar al organismo que labró una multa en La Pampa, averiguar el importe y presentar un descargo.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-la-pampa`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-la-pampa`.

## Resumen local

Multas de tránsito en La Pampa: la Ley 1713 no nombra quién juzga las actas provinciales; cómo ubicar al organismo emisor, pagar y hacer el descargo.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | La Pampa |
| Pagina publica | [patente.ar/multas-en-la-pampa](https://patente.ar/multas-en-la-pampa) |
| Slug publico | multas-en-la-pampa |
| Referencia de integracion | infracciones-la-pampa |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Gobierno de la Provincia de La Pampa |
| Host oficial | lapampa.gob.ar |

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
Idempotency-Key: multas-en-la-pampa-demo-001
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
- Jurisdicción declarada para La Pampa y provincia asociada
- Organismo o autoridad que interviene en la infracción cuando el proveedor lo devuelve
- Fecha, motivo, estado y monto informado cuando la jurisdicción lo devuelve
- Canales oficiales publicados por la jurisdicción consultada

La disponibilidad efectiva por API puede depender del contrato, la fuente activa, el estado operativo del organismo y el flujo asincronico configurado para la cuenta.


## Fuente local y canales oficiales

- Organismo o fuente informativa: Gobierno de la Provincia de La Pampa
- Sitio oficial: [lapampa.gob.ar](https://www.lapampa.gob.ar/)


## Contexto del organismo

Ninguna fuente oficial consultada nombra el organismo que juzga las infracciones de tránsito provinciales en La Pampa. La Ley 1713 (26/09/1996), que adhiere a la Ley Nacional de Tránsito, dice que el Poder Ejecutivo sanciona por medio de los órganos que en cada caso se determine, con recurso ante el juez de faltas de la Ley 1123. El Decreto 737/97 asigna a la Policía de la Provincia el control del tránsito. El organismo emisor figura en el acta: el pago, la liquidación o el descargo siguen el canal que indique la notificación.


## Pago online

No se confirmó un portal oficial único de pago online para todas las multas de La Pampa. Si existe liquidación digital, usá únicamente el enlace publicado por el Gobierno de la Provincia de La Pampa, SINAI o el organismo emisor del acta.


## Pago presencial

La fuente oficial consultada no publica en forma suficiente un punto presencial único para todas las actas de La Pampa. Presentate solo ante el canal indicado por el Gobierno de la Provincia de La Pampa o por la notificación recibida, con dominio, DNI y número de acta.


## Pago voluntario o descuento

El pago voluntario o descuento por pronto pago depende de la liquidación oficial, la fecha de notificación y la normativa aplicable al acta concreta.


## Descargo

Si considerás que una multa en La Pampa fue mal labrada o tenés documentación para impugnarla, presentá el descargo por el canal oficial del organismo emisor o por el medio indicado en la notificación.


## Pasos de descargo

- **Identificá el acta:** Reuní número de acta, dominio, fecha de infracción y organismo emisor.
- **Prepará la documentación:** Tené a mano DNI, licencia, cédula o título del vehículo y la prueba que respalde tu presentación.
- **Presentá el descargo:** Usá el canal oficial publicado por el Gobierno de la Provincia de La Pampa o el que indique la notificación recibida.
- **Seguimiento:** Guardá constancia de la presentación y consultá el estado por número de expediente, acta o dominio.


## Plazos

Los plazos para pagar, adherir a pago voluntario o presentar descargo en La Pampa dependen de la notificación y de la normativa aplicable a la autoridad que emitió el acta. Usá siempre el plazo que figure en la liquidación oficial.


## Plazos operativos

- **Pago voluntario:** Si la autoridad lo habilita, el vencimiento y descuento aparecen en la liquidación oficial.
- **Descargo:** El plazo corre desde la notificación del acta o desde la fecha indicada por el organismo emisor.
- **Prescripción:** La prescripción depende del tipo de falta y de la normativa nacional, provincial o municipal aplicable.


## Rutas, controles y SINAI

Si la infracción fue labrada en rutas nacionales, provinciales o por una autoridad distinta a la Provincia de La Pampa, puede no tramitarse por el canal local de La Pampa. En esos casos conviene consultar SINAI o el organismo emisor que figure en el acta. Referencia nacional: [SINAI](https://consultainfracciones.seguridadvial.gob.ar).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales o nacionales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo vinculado a La Pampa, consultá multas pendientes antes de cerrar la operación. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas pendientes pueden aparecer al transferir el vehículo
- El comprador puede recibir una deuda que no estaba contemplada en el precio
- Consultar la patente antes de firmar evita costos y demoras administrativas


## Consulta web usada como referencia

- **Identificá el acta:** Buscá el dominio, el número de acta y el organismo emisor en la notificación.
- **Revisá las fuentes disponibles:** Al ingresar una patente, el informe muestra las actas que devuelven las fuentes disponibles. Un resultado vacío no acredita libre deuda.
- **Revisá el detalle:** Compará el dominio, el lugar, la fecha y el organismo emisor con los datos de tu notificación.
- **Usá el canal oficial:** Para pagar, pedir una liquidación o presentar descargo, verificá siempre el canal oficial publicado por el Gobierno de la Provincia de La Pampa.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Zonas y jurisdicciones de La Pampa

Esta guía aplica para infracciones informadas por organismos de alcance provincial

- Capital y localidades de La Pampa
- Rutas provinciales de La Pampa
- Controles urbanos dentro de La Pampa
- Accesos y travesías urbanas
- Jurisdicciones adheridas o informadas por el organismo emisor


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Santa Isabel por patente](https://patente.ar/multas-en-santa-isabel)
- [Consultar multas en Alcira Gigena por patente](https://patente.ar/multas-en-alcira-gigena)
- [Consultar multas en Alpa Corral por patente](https://patente.ar/multas-en-alpa-corral)
- [Consultar multas en Alta Gracia por patente](https://patente.ar/multas-en-alta-gracia)
- [Consultar multas en Arias por patente](https://patente.ar/multas-en-arias)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en La Pampa por patente?

Consultá al organismo que figura en la notificación con el dominio y, si lo tenés, el número de acta. Un informe sin resultados no descarta multas en La Pampa.

### ¿Qué organismo gestiona las multas en La Pampa?

Ninguna fuente oficial consultada nombra el organismo provincial que juzga las infracciones de tránsito en La Pampa. El organismo emisor figura en el acta: las infracciones de un municipio o de controles nacionales pueden corresponder a otra autoridad o a SINAI.

### ¿Puedo pagar multas de La Pampa online?

Usá solo canales oficiales publicados por el Gobierno de la Provincia de La Pampa, SINAI o el organismo que figure en el acta.

## Probar La Pampa en Playground

Para validar una consulta de multas en La Pampa, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en La Pampa](https://patente.ar/multas-en-la-pampa)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
