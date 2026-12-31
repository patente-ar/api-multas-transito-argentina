---
title: "API multas en Bahía Blanca por patente"
description: "Documentacion para integrar consulta de multas de transito en Bahía Blanca por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-bahia-blanca/
---

# API multas en Bahía Blanca por patente

Consultá tus multas de tránsito en Bahía Blanca por patente y revisá qué organismo interviene, cómo pagar y dónde presentar un descargo.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-bahia-blanca`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-bahia-blanca`.

## Resumen local

Cómo consultar y pagar multas de tránsito en Bahía Blanca: Tribunal de Faltas, descargo y rutas en InfraccionesBA. Sitio oficial: bahia.gob.ar/tribunaldefaltas.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Bahía Blanca |
| Pagina publica | [patente.ar/multas-en-bahia-blanca](https://patente.ar/multas-en-bahia-blanca) |
| Slug publico | multas-en-bahia-blanca |
| Referencia de integracion | infracciones-bahia-blanca |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Tribunal de Faltas de Bahía Blanca |
| Host oficial | bahia.gob.ar/tribunaldefaltas |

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
Idempotency-Key: multas-en-bahia-blanca-demo-001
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

- Consulta de infracciones por dominio del vehículo
- Organismo o autoridad que interviene en la infracción
- Fecha, motivo, estado y monto informado cuando la jurisdicción lo devuelve
- Canales oficiales de pago o atención publicados por la jurisdicción
- Diferencia entre actas municipales y controles provinciales o nacionales

La disponibilidad efectiva por API puede depender del contrato, la fuente activa, el estado operativo del organismo y el flujo asincronico configurado para la cuenta.


## Fuente local y canales oficiales

- Organismo o fuente informativa: Tribunal de Faltas de Bahía Blanca
- Direccion publicada: Brown 1112/38 (esquina Misiones), Bahía Blanca
- Horario publicado: Lunes a viernes de 8:00 a 13:00
- Telefono o canal publicado: 0291 456-3981
- Sitio oficial: [bahia.gob.ar/tribunaldefaltas](https://www.bahia.gob.ar/tribunaldefaltas/)


## Contexto del organismo

El Tribunal de Faltas de Bahía Blanca atiende infracciones municipales de tránsito, actas por estacionamiento medido y otras faltas locales. El municipio publica canales para consultar infracciones, emitir recibos y gestionar presentaciones vinculadas a actas municipales. Dirección, horario y teléfono verificados el 25/11/2026 en bahia.gob.ar. InfraccionesBA todavía lo ubica en Estomba 458, con el mismo teléfono; la sede vigente es la de Brown, donde la Municipalidad licitó obras para sus oficinas en julio de 2024.


## Pago online

El municipio publica accesos digitales para consultas, recibos e infracciones municipales desde bahia.gob.ar y el sistema de estacionamiento medido. Para actas de rutas provinciales o nacionales, usá el portal indicado por la autoridad que emitió el acta.


## Pago presencial

Podés gestionar infracciones municipales ante el Tribunal de Faltas o mediante los canales de recaudación municipal publicados por Bahía Blanca. Conservá el número de acta o dominio para identificar el trámite.


## Pago voluntario o descuento

Cuando el acta admite pago voluntario o modalidad abreviada, la condición aparece en la liquidación municipal o en el acta. Si no figura, corresponde consultar el expediente en el Tribunal de Faltas.


## Descargo

Si considerás que una multa en Bahía Blanca fue mal labrada o tenés documentación para impugnarla, presentá el descargo por el canal oficial del Tribunal de Faltas de Bahía Blanca. Antes de iniciar el trámite, consultá la patente en Patente.ar para ubicar las actas disponibles.


## Pasos de descargo

- **Identificá el acta:** Reuní número de acta, dominio, fecha de infracción y organismo emisor.
- **Prepará la documentación:** Tené a mano DNI, licencia, cédula o título del vehículo y la prueba que respalde tu presentación.
- **Presentá el descargo:** Usá el canal oficial del Tribunal de Faltas de Bahía Blanca o el que indique la notificación recibida.
- **Seguimiento:** Guardá constancia de la presentación y consultá el estado por el número de expediente o acta.


## Plazos

Los plazos para pagar, adherir a pago voluntario o presentar descargo dependen de la notificación y de la normativa aplicable a la autoridad que emitió el acta. Para Bahía Blanca, usá siempre el plazo que figure en el acta o liquidación oficial.


## Plazos operativos

- **Pago voluntario:** Si la autoridad lo habilita, el vencimiento y descuento aparecen en la liquidación oficial.
- **Descargo:** El plazo corre desde la notificación del acta o desde la fecha indicada por el organismo emisor.
- **Prescripción:** La prescripción depende del tipo de falta y de la normativa nacional, provincial o municipal aplicable.


## Rutas, controles y SINAI

Las infracciones de tránsito en rutas, caminos, autopistas, autovías o semiautopistas provinciales o nacionales que pasan por el partido de Bahía Blanca, aunque crucen el ejido urbano, las juzga la Justicia Administrativa de Infracciones de Tránsito Provincial (Ley 13.927, art. 32). Por eso pueden no figurar entre las multas municipales: consultalas en InfraccionesBA, el sitio de la Provincia. Si la infracción fue en una ruta nacional y tu domicilio está en una jurisdicción adherida al sistema de cooperación interprovincial, podés pedir que la juzgue el juez de tu domicilio. Referencia: [infraccionesba.gba.gob.ar](https://infraccionesba.gba.gob.ar).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo vinculado a Bahía Blanca, consultá multas pendientes antes de cerrar la operación. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas pendientes pueden aparecer al transferir el vehículo
- El comprador puede recibir una deuda que no estaba contemplada en el precio
- Consultar la patente antes de firmar evita costos y demoras administrativas


## Consulta web usada como referencia

- **Ingresá el dominio:** Escribí la patente del vehículo en el buscador de Patente.ar, con formato viejo o Mercosur.
- **Consulta por jurisdicción:** Patente.ar consulta las infracciones disponibles para Bahía Blanca y las cruza con otras jurisdicciones integradas.
- **Revisá el detalle:** Cuando hay actas disponibles, vas a ver fecha, motivo, estado, monto informado y organismo emisor.
- **Usá el canal oficial:** Para pagar, pedir una liquidación o presentar descargo, seguí el canal oficial del Tribunal de Faltas de Bahía Blanca.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Barrios y zonas de Bahía Blanca

Esta guía aplica para infracciones de tránsito en toda la ciudad

- Centro
- Bella Vista
- Universitario
- Patagonia
- Villa Mitre
- Ingeniero White
- General Daniel Cerri
- Cabildo
- Villa Bordeu


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas en Lanús por patente](https://patente.ar/multas-en-lanus)
- [Consultar multas en Lomas de Zamora por patente](https://patente.ar/multas-en-lomas-de-zamora)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en Bahía Blanca por patente?

Ingresá el dominio en Patente.ar. Si la jurisdicción devuelve datos para Bahía Blanca, vas a ver las infracciones disponibles y el organismo que interviene.

### ¿Qué organismo gestiona las multas en Bahía Blanca?

Las actas municipales se canalizan por el Tribunal de Faltas de Bahía Blanca. Las infracciones de rutas o controles provinciales y nacionales pueden corresponder a otra autoridad.

### ¿Puedo pagar multas de Bahía Blanca online?

El municipio publica accesos digitales para consultas, recibos e infracciones municipales desde bahia.gob.ar y el sistema de estacionamiento medido. Para actas de rutas provinciales o nacionales, usá el portal indicado por la autoridad que emitió el acta.

## Probar Bahía Blanca en Playground

Para validar una consulta de multas en Bahía Blanca, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Bahía Blanca](https://patente.ar/multas-en-bahia-blanca)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
