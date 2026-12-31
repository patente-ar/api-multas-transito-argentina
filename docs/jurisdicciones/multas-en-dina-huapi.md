---
title: "API multas en Dina Huapi por patente"
description: "Documentacion para integrar consulta de multas de transito en Dina Huapi por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-dina-huapi/
---

# API multas en Dina Huapi por patente

Información del portal municipal de Dina Huapi, Río Negro, y del alcance de su integración en Patente.ar.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-dina-huapi`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-dina-huapi`.

## Resumen local

Información sobre multas municipales de Dina Huapi, Río Negro. Pago y descargo: portal de Dina Huapi en consultainfracciones.com.ar.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Dina Huapi |
| Pagina publica | [patente.ar/multas-en-dina-huapi](https://patente.ar/multas-en-dina-huapi) |
| Slug publico | multas-en-dina-huapi |
| Referencia de integracion | infracciones-dina-huapi |
| Ultima actualizacion | 2026-11-24 |
| Organismo o fuente | Portal municipal de Dina Huapi |
| Host oficial | Portal de Dina Huapi en consultainfracciones.com.ar |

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
Idempotency-Key: multas-en-dina-huapi-demo-001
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

- Identidad municipal de Dina Huapi, Río Negro
- Disponibilidad de nuevas consultas sujeta al estado de la integración
- Patente y CUIT contemplados por el contrato, sin certificación de consulta real en esta incorporación
- Separación entre la fuente municipal y SINAI
- Datos y documentos sujetos a lo que devuelva cada fuente

La disponibilidad efectiva por API puede depender del contrato, la fuente activa, el estado operativo del organismo y el flujo asincronico configurado para la cuenta.


## Fuente local y canales oficiales

- Organismo o fuente informativa: Portal municipal de Dina Huapi
- Sitio oficial: [Portal de Dina Huapi en consultainfracciones.com.ar](https://consultainfracciones.com.ar/dina_huapi/home?d=dina_huapi)


## Contexto del organismo

El contrato del proveedor identifica este portal para Dina Huapi, Río Negro. Esta ficha registra la fuente y no certifica su disponibilidad actual ni los trámites que ofrece.


## Pago online

La incorporación del portal no garantiza pagos online ni la generación de documentos. Para CUIT no se promete PDF, boleta o enlace de pago; usá únicamente la liquidación y el canal que confirme el organismo emisor.


## Pago presencial

Revisá el organismo emisor y los canales de atención que figuren en el acta. Esta ficha no confirma sedes, horarios ni requisitos presenciales.


## Pago voluntario o descuento

Esta ficha no confirma descuentos ni vencimientos. Revisá la liquidación vigente y la información del organismo emisor.


## Descargo

Para una consulta o presentación sobre un acta, usá el canal indicado por el organismo que la emitió. Esta ficha no determina requisitos ni plazos del trámite.


## Pasos de descargo

- **Identificá la fuente:** Revisá qué organismo figura en el acta; la fuente municipal y SINAI se administran por separado.
- **Reuní la información:** Tené a mano el número de acta, la patente y la documentación que te solicite el organismo.
- **Confirmá el canal:** Consultá al organismo emisor cómo presentar documentación y conservar la constancia.


## Plazos

Esta incorporación de catálogo no verifica plazos legales, importes ni condiciones de pago.


## Plazos operativos

- **Liquidación:** Confirmá con el organismo emisor el importe y el vencimiento que correspondan al acta.
- **Presentaciones:** Revisá la notificación y el canal oficial antes de realizar una presentación.


## Rutas, controles y SINAI

Dina Huapi se conserva como localidad informativa de SINAI. La integración municipal y SINAI son fuentes independientes: SINAI tiene un único estado nacional y no un interruptor por localidad. La aparición de esta localidad no activa el portal municipal ni demuestra que ambas fuentes respondieron. Referencia nacional: [SINAI](https://consultainfracciones.seguridadvial.gob.ar).


## Controles frecuentes

- Actas informadas por el sistema nacional
- Organismo emisor identificado en cada resultado



## Compra venta y riesgo operativo

Antes de tomar decisiones sobre un vehículo, distinguí los registros históricos de una consulta actual. Una fuente inactiva o sin respuesta no acredita ausencia de multas.


## Puntos a revisar antes de operar

- Revisá la fuente y la fecha de cada resultado disponible
- Una consulta a otra jurisdicción no sustituye la fuente municipal
- Contrastá las actas con la información del organismo emisor


## Consulta web usada como referencia

- **Revisá la disponibilidad:** El estado de la integración indica si pueden iniciarse consultas. El alta de una ficha pública no activa la fuente.
- **Distinguí la modalidad:** El contrato contempla patente y CUIT para el municipio. CUIT requiere habilitación y validación operativa; no garantiza PDF, boleta ni enlace de pago.
- **Identificá cada resultado:** Cuando existan registros, revisá la fuente, el dominio del vehículo y la fecha. Un registro histórico no es una consulta actual.
- **Consultá al organismo emisor:** Para pagos, aclaraciones o presentaciones, seguí los canales que figuren en el acta o portal correspondiente.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Alcance de la fuente municipal

La jurisdicción municipal no sustituye las consultas de otras fuentes.

- Dina Huapi, Río Negro


## Jurisdicciones cercanas o relacionadas

- [Información de multas en Cinco Saltos](https://patente.ar/multas-en-cinco-saltos)
- [Información de multas en Villa La Angostura](https://patente.ar/multas-en-villa-la-angostura)
- [Información de multas en SINAI](https://patente.ar/multas-en-sinai)


## Preguntas frecuentes para integradores

### ¿Ya puedo consultar multas de Dina Huapi en Patente.ar?

El alta municipal se publica inicialmente inactiva. Para habilitarla, el proveedor tiene que permitir consultar el municipio y SINAI de forma independiente. Esta ficha no confirma consultas nuevas disponibles.

### ¿Qué significa que la integración esté inactiva?

No se envían consultas nuevas a esa integración. La ficha pública y los registros que ya existan pueden seguir disponibles.

### ¿La capacidad CUIT confirma que la consulta ya funciona?

No. Indica que el contrato del proveedor contempla la modalidad. Hace falta habilitación y validación operativa antes de anunciar su disponibilidad; no incluye una promesa de PDF, boleta o enlace de pago.

## Probar Dina Huapi en Playground

Para validar una consulta de multas en Dina Huapi, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Dina Huapi](https://patente.ar/multas-en-dina-huapi)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
