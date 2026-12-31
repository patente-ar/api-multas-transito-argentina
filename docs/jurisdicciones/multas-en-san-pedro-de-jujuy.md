---
title: "API multas en San Pedro de Jujuy por patente"
description: "Documentacion para integrar consulta de multas de transito en San Pedro de Jujuy por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-san-pedro-de-jujuy/
---

# API multas en San Pedro de Jujuy por patente

Cómo identificar al organismo que labró una multa en San Pedro de Jujuy, averiguar el importe y presentar un descargo.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-san-pedro-de-jujuy`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-san-pedro-jujuy`.

## Resumen local

Cómo consultar y pagar multas de tránsito en San Pedro de Jujuy: Juzgado de Faltas, sede, horario y descargo. Sitio oficial: sanpedrodejujuy.gob.ar.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | San Pedro de Jujuy |
| Pagina publica | [patente.ar/multas-en-san-pedro-de-jujuy](https://patente.ar/multas-en-san-pedro-de-jujuy) |
| Slug publico | multas-en-san-pedro-de-jujuy |
| Referencia de integracion | infracciones-san-pedro-jujuy |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Juzgado de Faltas de San Pedro de Jujuy |
| Host oficial | sanpedrodejujuy.gob.ar |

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
Idempotency-Key: multas-en-san-pedro-de-jujuy-demo-001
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
- Organismo o autoridad que interviene en la infracción
- Fecha, motivo, estado y monto informado cuando la jurisdicción lo devuelve
- Canales oficiales de pago o atención publicados por la jurisdicción
- Diferencia entre actas municipales y controles provinciales o nacionales

La disponibilidad efectiva por API puede depender del contrato, la fuente activa, el estado operativo del organismo y el flujo asincronico configurado para la cuenta.


## Fuente local y canales oficiales

- Organismo o fuente informativa: Juzgado de Faltas de San Pedro de Jujuy
- Direccion publicada: Calle Buenos Aires 286, barrio 23 de Agosto, San Pedro de Jujuy
- Horario publicado: 8:00 a 13:00 y 15:00 a 19:00
- Sitio oficial: [sanpedrodejujuy.gob.ar](https://sanpedrodejujuy.gob.ar/)


## Contexto del organismo

San Pedro de Jujuy publica canales municipales de atención y trámites. Las actas de tránsito locales se gestionan por el Juzgado de Faltas o el área municipal indicada en la notificación. Dirección y horario verificados el 25/11/2026 en sanpedrodejujuy.gob.ar (nota municipal del 07/05/2026).


## Pago online

La Municipalidad de San Pedro de Jujuy no publica un portal de pago en línea para todas las multas de tránsito. Las infracciones de estacionamiento medido se pagan desde la App SEM San Pedro de Jujuy o en efectivo en los puntos de venta adheridos. Para las demás actas, seguí lo que indique la notificación o consultá en el Juzgado de Faltas. Para controles provinciales o nacionales, seguí al organismo emisor.


## Pago presencial

Para actas municipales, consultá al Juzgado de Faltas o a la Municipalidad de San Pedro de Jujuy con dominio, DNI y número de acta.


## Pago voluntario o descuento

El pago voluntario depende de lo que indique el acta o la liquidación oficial.


## Descargo

Si considerás que una multa en San Pedro de Jujuy fue mal labrada o tenés documentación para impugnarla, presentá el descargo por el canal oficial del Juzgado de Faltas de San Pedro de Jujuy.


## Pasos de descargo

- **Identificá el acta:** Reuní número de acta, dominio, fecha de infracción y organismo emisor.
- **Prepará la documentación:** Tené a mano DNI, licencia, cédula o título del vehículo y la prueba que respalde tu presentación.
- **Presentá el descargo:** Usá el canal oficial del Juzgado de Faltas de San Pedro de Jujuy o el que indique la notificación recibida.
- **Seguimiento:** Guardá constancia de la presentación y consultá el estado por el número de expediente o acta.


## Plazos

Los plazos para pagar, adherir a pago voluntario o presentar descargo dependen de la notificación y de la normativa aplicable a la autoridad que emitió el acta. Para San Pedro de Jujuy, usá siempre el plazo que figure en el acta o liquidación oficial.


## Plazos operativos

- **Pago voluntario:** Si la autoridad lo habilita, el vencimiento y descuento aparecen en la liquidación oficial.
- **Descargo:** El plazo corre desde la notificación del acta o desde la fecha indicada por el organismo emisor.
- **Prescripción:** La prescripción depende del tipo de falta y de la normativa nacional, provincial o municipal aplicable.


## Rutas, controles y SINAI

Si la infracción fue labrada en rutas nacionales, provinciales o por una autoridad distinta al Juzgado de Faltas de San Pedro de Jujuy, puede no tramitarse por el canal municipal. En esos casos conviene consultar el sistema SINAI o el organismo emisor que figura en el acta. Referencia nacional: [SINAI](https://consultainfracciones.seguridadvial.gob.ar).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo vinculado a San Pedro de Jujuy, consultá multas pendientes antes de cerrar la operación. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas pendientes pueden aparecer al transferir el vehículo
- El comprador puede recibir una deuda que no estaba contemplada en el precio
- Consultar la patente antes de firmar evita costos y demoras administrativas


## Consulta web usada como referencia

- **Identificá el acta:** Buscá el dominio, el número de acta y el organismo emisor en la notificación.
- **Revisá las fuentes disponibles:** Ingresá la patente para revisar las infracciones que informe SINAI. La cobertura depende de qué actas publique.
- **Revisá el detalle:** Compará el dominio, el lugar, la fecha y el organismo emisor con los datos de tu notificación.
- **Usá el canal oficial:** Para pagar, pedir una liquidación o presentar descargo, seguí el canal oficial del Juzgado de Faltas de San Pedro de Jujuy.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Barrios y zonas de San Pedro de Jujuy

Esta guía aplica para infracciones de tránsito en toda la ciudad

- Centro
- Barrio Belgrano
- Barrio La Merced
- Barrio Santa Rosa


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas en Lanús por patente](https://patente.ar/multas-en-lanus)
- [Consultar multas en Lomas de Zamora por patente](https://patente.ar/multas-en-lomas-de-zamora)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en San Pedro de Jujuy por patente?

Buscá por patente las actas que publique SINAI. Para confirmar las demás infracciones de San Pedro de Jujuy, consultá al organismo emisor.

### ¿Qué organismo gestiona las multas en San Pedro de Jujuy?

Las actas municipales se canalizan por el Juzgado de Faltas de San Pedro de Jujuy. Las infracciones de rutas o controles provinciales y nacionales pueden corresponder a otra autoridad.

### ¿Puedo pagar multas de San Pedro de Jujuy online?

La Municipalidad de San Pedro de Jujuy no publica un portal de pago en línea para todas las multas de tránsito. Las infracciones de estacionamiento medido se pagan desde la App SEM San Pedro de Jujuy o en efectivo en los puntos de venta adheridos. Para las demás actas, seguí lo que indique la notificación o consultá en el Juzgado de Faltas. Para controles provinciales o nacionales, seguí al organismo emisor.

## Probar San Pedro de Jujuy en Playground

Para validar una consulta de multas en San Pedro de Jujuy, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en San Pedro de Jujuy](https://patente.ar/multas-en-san-pedro-de-jujuy)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
