---
title: "API multas en Florencio Varela por patente"
description: "Documentacion para integrar consulta de multas de transito en Florencio Varela por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-florencio-varela/
---

# API multas en Florencio Varela por patente

Información de Florencio Varela, fuentes de atención e historial de infracciones ya registrado en Patente.ar.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-florencio-varela`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-florencio-varela`.

## Resumen local

Información de multas de Florencio Varela e historial conservado. Cuando la integración está inactiva, Patente.ar no realiza nuevas consultas municipales.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Florencio Varela |
| Pagina publica | [patente.ar/multas-en-florencio-varela](https://patente.ar/multas-en-florencio-varela) |
| Slug publico | multas-en-florencio-varela |
| Referencia de integracion | infracciones-florencio-varela |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Juzgado de Faltas N.º 3 de Florencio Varela |
| Host oficial | florenciovarela.gov.ar |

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
Idempotency-Key: multas-en-florencio-varela-demo-001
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

- Historial de infracciones ya registrado para Florencio Varela
- Organismo o autoridad que interviene en la infracción
- Fecha, motivo, estado y monto informado cuando la jurisdicción lo devuelve
- Canales oficiales de pago o atención publicados por la jurisdicción
- Diferencia entre actas municipales y controles provinciales o nacionales

La disponibilidad efectiva por API puede depender del contrato, la fuente activa, el estado operativo del organismo y el flujo asincronico configurado para la cuenta.


## Fuente local y canales oficiales

- Organismo o fuente informativa: Juzgado de Faltas N.º 3 de Florencio Varela
- Direccion publicada: Lavalle 550, Florencio Varela
- Horario publicado: 8:00 a 13:30
- Telefono o canal publicado: 011 4287-1461
- Sitio oficial: [florenciovarela.gov.ar](https://www.florenciovarela.gov.ar/)


## Contexto del organismo

El municipio de Florencio Varela publica trámites y normativa municipal vinculada con infracciones. InfraccionesBA lista el Juzgado de Faltas N.º 3 como el juzgado municipal de tránsito. Las actas de tránsito locales se gestionan por los canales municipales y las infracciones de rutas por el organismo emisor correspondiente. Dirección, horario y teléfono verificados el 25/11/2026 en InfraccionesBA, el listado provincial de juzgados de tránsito.


## Pago online

El municipio publica trámites digitales y canales de atención, pero la liquidación válida depende del acta. Para infracciones provinciales o nacionales, usá InfraccionesBA o el portal del organismo emisor.


## Pago presencial

Las actas municipales se gestionan ante el Juzgado de Faltas N.º 3 o el área indicada por Florencio Varela. Llevá DNI, dominio y número de acta.


## Pago voluntario o descuento

El pago voluntario depende de la etapa del expediente y debe figurar en la liquidación oficial emitida por el municipio o la autoridad vial.


## Descargo

Si necesitás realizar una presentación sobre un acta de Florencio Varela, revisá el canal indicado por el organismo emisor. Los registros históricos de Patente.ar pueden servir como referencia, pero no sustituyen la notificación ni confirman el estado actual del expediente.


## Pasos de descargo

- **Identificá el acta:** Reuní número de acta, dominio, fecha de infracción y organismo emisor.
- **Prepará la documentación:** Tené a mano DNI, licencia, cédula o título del vehículo y la prueba que respalde tu presentación.
- **Presentá el descargo:** Usá el canal oficial del Juzgado de Faltas N.º 3 de Florencio Varela o el que indique la notificación recibida.
- **Seguimiento:** Guardá constancia de la presentación y consultá el estado por el número de expediente o acta.


## Plazos

Los plazos para pagar, adherir a pago voluntario o presentar descargo dependen de la notificación y de la normativa aplicable a la autoridad que emitió el acta. Para Florencio Varela, usá siempre el plazo que figure en el acta o liquidación oficial.


## Plazos operativos

- **Pago voluntario:** Si la autoridad lo habilita, el vencimiento y descuento aparecen en la liquidación oficial.
- **Descargo:** El plazo corre desde la notificación del acta o desde la fecha indicada por el organismo emisor.
- **Prescripción:** La prescripción depende del tipo de falta y de la normativa nacional, provincial o municipal aplicable.


## Rutas, controles y SINAI

Las infracciones de tránsito en rutas, caminos, autopistas, autovías o semiautopistas provinciales o nacionales que pasan por el partido de Florencio Varela, aunque crucen el ejido urbano, las juzga la Justicia Administrativa de Infracciones de Tránsito Provincial (Ley 13.927, art. 32). Por eso pueden no figurar entre las multas municipales: consultalas en InfraccionesBA, el sitio de la Provincia. Si la infracción fue en una ruta nacional y tu domicilio está en una jurisdicción adherida al sistema de cooperación interprovincial, podés pedir que la juzgue el juez de tu domicilio. Referencia: [infraccionesba.gba.gob.ar](https://infraccionesba.gba.gob.ar).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo vinculado a Florencio Varela, distinguí una consulta actual de los datos conservados. Una integración inactiva no acredita ausencia de multas; contrastá la información con el organismo emisor.


## Puntos a revisar antes de operar

- Las multas pendientes pueden aparecer al transferir el vehículo
- El comprador puede recibir una deuda que no estaba contemplada en el precio
- Los registros históricos no sustituyen una consulta actual al organismo emisor


## Consulta web usada como referencia

- **Revisá la disponibilidad:** El estado de la integración determina si se realizan nuevas consultas. Una ficha pública no equivale a una fuente activa.
- **Conservá la referencia histórica:** Los registros anteriores siguen identificados como Florencio Varela. La baja de nuevas consultas no elimina actas ni reportes existentes.
- **Revisá el detalle:** En los registros ya disponibles, revisá fecha, fuente y datos del acta. Su conservación no constituye una actualización del estado de la multa.
- **Usá el canal oficial:** Para pagar, pedir una liquidación o presentar descargo, seguí el canal oficial del Juzgado de Faltas N.º 3 de Florencio Varela.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Localidades relacionadas

- Florencio Varela
- Bosques
- Gobernador Costa
- Ingeniero Allan
- La Capilla
- Villa Vatteone


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas en Lanús por patente](https://patente.ar/multas-en-lanus)
- [Consultar multas en Lomas de Zamora por patente](https://patente.ar/multas-en-lomas-de-zamora)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en Florencio Varela por patente?

Revisá primero el estado de la integración. Cuando figura Inactiva, Patente.ar no envía consultas nuevas ni reintentos a Florencio Varela. Los registros anteriores se conservan y no acreditan la situación actual del vehículo.

### ¿Qué organismo gestiona las multas en Florencio Varela?

Las actas municipales se canalizan por el Juzgado de Faltas N.º 3 de Florencio Varela. Las infracciones de rutas o controles provinciales y nacionales pueden corresponder a otra autoridad.

### ¿Puedo pagar multas de Florencio Varela online?

El municipio publica trámites digitales y canales de atención, pero la liquidación válida depende del acta. Para infracciones provinciales o nacionales, usá InfraccionesBA o el portal del organismo emisor.

## Probar Florencio Varela en Playground

Para validar una consulta de multas en Florencio Varela, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Florencio Varela](https://patente.ar/multas-en-florencio-varela)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
