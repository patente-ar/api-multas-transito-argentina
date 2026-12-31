---
title: "API multas en Bonpland por patente"
description: "Documentacion para integrar consulta de multas de transito en Bonpland por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-bonpland/
---

# API multas en Bonpland por patente

Consultá tus multas de tránsito en Bonpland por patente y revisá qué organismo interviene, cómo pagar y dónde presentar un descargo.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-bonpland`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-bonpland`.

## Resumen local

Multas de tránsito en Bonpland: la ANSV autorizó radares municipales en la RN 14 y el Municipio no publica juzgado de faltas. Pago y descargo.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Bonpland |
| Pagina publica | [patente.ar/multas-en-bonpland](https://patente.ar/multas-en-bonpland) |
| Slug publico | multas-en-bonpland |
| Referencia de integracion | infracciones-bonpland |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Municipio de Bonpland |
| Host oficial | munired.mcypcorrientes.gob.ar/municipios-de-corrientes/bonpland |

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
Idempotency-Key: multas-en-bonpland-demo-001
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

- Organismo o fuente informativa: Municipio de Bonpland
- Sitio oficial: [munired.mcypcorrientes.gob.ar/municipios-de-corrientes/bonpland](https://munired.mcypcorrientes.gob.ar/municipios-de-corrientes/bonpland)


## Contexto del organismo

La ficha del Municipio de Bonpland en Munired, el portal de municipios de la Provincia de Corrientes, no nombra un juzgado ni un tribunal de faltas. La Disposición 212/2022 de la Agencia Nacional de Seguridad Vial (ANSV), publicada en el Boletín Oficial el 29/03/2022, homologó y autorizó al municipio a usar dos cinemómetros fijos en la Ruta Nacional 14, km 470,2. Si una multa fue emitida por el Municipio de Bonpland, el trámite de pago, liquidación o descargo debe seguir el canal oficial del Municipio de Bonpland o el indicado en la notificación.


## Pago online

No hay un portal municipal oficial de pago online publicado para Bonpland en la fuente oficial consultada. Si el acta corresponde a una ruta nacional o provincial, revisá el organismo emisor y el sistema SINAI.


## Pago presencial

Para actas municipales, la vía prudente es consultar al Municipio de Bonpland con el número de acta, dominio y DNI del titular o conductor. Patente.ar muestra las infracciones disponibles por patente cuando la integración devuelve datos.


## Pago voluntario o descuento

La fuente oficial consultada no publica condiciones de pago voluntario para Bonpland. Usá el monto y vencimiento indicados en el acta o en la respuesta del municipio.


## Descargo

Si considerás que una multa en Bonpland fue mal labrada o tenés documentación para impugnarla, presentá el descargo por el canal oficial del Municipio de Bonpland. Antes de iniciar el trámite, consultá la patente en Patente.ar para ubicar las actas disponibles.


## Pasos de descargo

- **Identificá el acta:** Reuní número de acta, dominio, fecha de infracción y organismo emisor.
- **Prepará la documentación:** Tené a mano DNI, licencia, cédula o título del vehículo y la prueba que respalde tu presentación.
- **Presentá el descargo:** Usá el canal oficial del Municipio de Bonpland o el que indique la notificación recibida.
- **Seguimiento:** Guardá constancia de la presentación y consultá el estado por el número de expediente o acta.


## Plazos

Los plazos para pagar, adherir a pago voluntario o presentar descargo dependen de la notificación y de la normativa aplicable a la autoridad que emitió el acta. Para Bonpland, usá siempre el plazo que figure en el acta o liquidación oficial.


## Plazos operativos

- **Pago voluntario:** Si la autoridad lo habilita, el vencimiento y descuento aparecen en la liquidación oficial.
- **Descargo:** El plazo corre desde la notificación del acta o desde la fecha indicada por el organismo emisor.
- **Prescripción:** La prescripción depende del tipo de falta y de la normativa nacional, provincial o municipal aplicable.


## Rutas, controles y SINAI

Si la infracción fue labrada en rutas nacionales, provinciales o por una autoridad distinta al Municipio de Bonpland, puede no tramitarse por el canal local de Bonpland. La Agencia Nacional de Seguridad Vial autorizó al municipio a usar cinemómetros en la Ruta Nacional 14 (Disposición 212/2022, Boletín Oficial del 29/03/2022), así que una fotomulta en esa ruta puede ser municipal. Ante la duda, mirá el organismo emisor que figura en el acta o consultá SINAI. Referencia nacional: [SINAI](https://consultainfracciones.seguridadvial.gob.ar).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo vinculado a Bonpland, consultá multas pendientes antes de cerrar la operación. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas pendientes pueden aparecer al transferir el vehículo
- El comprador puede recibir una deuda que no estaba contemplada en el precio
- Consultar la patente antes de firmar evita costos y demoras administrativas


## Consulta web usada como referencia

- **Ingresá el dominio:** Escribí la patente del vehículo en el buscador de Patente.ar, con formato viejo o Mercosur.
- **Consulta por jurisdicción:** Patente.ar consulta las infracciones disponibles para Bonpland y las cruza con otras jurisdicciones integradas.
- **Revisá el detalle:** Cuando hay actas disponibles, vas a ver fecha, motivo, estado, monto informado y organismo emisor.
- **Usá el canal oficial:** Para pagar, pedir una liquidación o presentar descargo, seguí el canal oficial del Municipio de Bonpland.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Barrios y zonas de Bonpland

Esta guía aplica para infracciones de tránsito en toda la ciudad

- Centro de Bonpland
- Picada Bonpland


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas en Lanús por patente](https://patente.ar/multas-en-lanus)
- [Consultar multas en Lomas de Zamora por patente](https://patente.ar/multas-en-lomas-de-zamora)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en Bonpland por patente?

Ingresá el dominio en Patente.ar. Si la jurisdicción devuelve datos para Bonpland, vas a ver las infracciones disponibles y el organismo que interviene.

### ¿Qué organismo gestiona las multas en Bonpland?

Las actas municipales se canalizan por el Municipio de Bonpland. Las infracciones de rutas o controles provinciales y nacionales pueden corresponder a otra autoridad.

### ¿Puedo pagar multas de Bonpland online?

No hay un portal municipal oficial de pago online publicado para Bonpland en la fuente oficial consultada. Si el acta corresponde a una ruta nacional o provincial, revisá el organismo emisor y el sistema SINAI.

## Probar Bonpland en Playground

Para validar una consulta de multas en Bonpland, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Bonpland](https://patente.ar/multas-en-bonpland)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
