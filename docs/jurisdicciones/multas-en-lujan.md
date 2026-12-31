---
title: "API multas en Luján por patente"
description: "Documentacion para integrar consulta de multas de transito en Luján por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-lujan/
---

# API multas en Luján por patente

Consultá tus multas de tránsito en Luján por patente y revisá qué organismo interviene, cómo pagar y dónde presentar un descargo.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-lujan`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-lujan`.

## Resumen local

Cómo consultar y pagar multas de tránsito en Luján. Pago, descargo, rutas en InfraccionesBA y estacionamiento medido. Sitio oficial: lujan.gob.ar.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Luján |
| Pagina publica | [patente.ar/multas-en-lujan](https://patente.ar/multas-en-lujan) |
| Slug publico | multas-en-lujan |
| Referencia de integracion | infracciones-lujan |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Juzgado de Faltas Municipal de Luján |
| Host oficial | lujan.gob.ar |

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
Idempotency-Key: multas-en-lujan-demo-001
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

- Organismo o fuente informativa: Juzgado de Faltas Municipal de Luján
- Direccion publicada: San Martín 2050, Luján
- Horario publicado: 7:15 a 13:00
- Sitio oficial: [lujan.gob.ar](https://www.lujan.gob.ar/impuestos_tasas.php)


## Contexto del organismo

El Juzgado de Faltas Municipal de Luján atiende infracciones de tránsito locales. El municipio publica accesos para impuestos, tasas, estacionamiento e iTrámites, que sirven como canales oficiales para iniciar o consultar gestiones municipales. Dirección y horario verificados el 25/11/2026 en InfraccionesBA, el listado provincial de juzgados de tránsito.


## Pago online

Luján publica accesos oficiales a impuestos, tasas, estacionamiento e iTrámites. Si la infracción pertenece a rutas nacionales o provinciales, consultá InfraccionesBA o el portal indicado por la autoridad emisora.


## Pago presencial

Podés gestionar actas municipales ante el Juzgado de Faltas Municipal de Luján o por los canales de atención publicados por el municipio. Llevá dominio, DNI y número de acta.


## Pago voluntario o descuento

El pago voluntario depende de lo indicado en el acta o liquidación municipal. Si existe descuento, debe figurar junto con el vencimiento de la infracción.


## Descargo

Si considerás que una multa en Luján fue mal labrada o tenés documentación para impugnarla, presentá el descargo por el canal oficial del Juzgado de Faltas Municipal de Luján. Antes de iniciar el trámite, consultá la patente en Patente.ar para ubicar las actas disponibles.


## Pasos de descargo

- **Identificá el acta:** Reuní número de acta, dominio, fecha de infracción y organismo emisor.
- **Prepará la documentación:** Tené a mano DNI, licencia, cédula o título del vehículo y la prueba que respalde tu presentación.
- **Presentá el descargo:** Usá el canal oficial del Juzgado de Faltas Municipal de Luján o el que indique la notificación recibida.
- **Seguimiento:** Guardá constancia de la presentación y consultá el estado por el número de expediente o acta.


## Plazos

Los plazos para pagar, adherir a pago voluntario o presentar descargo dependen de la notificación y de la normativa aplicable a la autoridad que emitió el acta. Para Luján, usá siempre el plazo que figure en el acta o liquidación oficial.


## Plazos operativos

- **Pago voluntario:** Si la autoridad lo habilita, el vencimiento y descuento aparecen en la liquidación oficial.
- **Descargo:** El plazo corre desde la notificación del acta o desde la fecha indicada por el organismo emisor.
- **Prescripción:** La prescripción depende del tipo de falta y de la normativa nacional, provincial o municipal aplicable.


## Rutas, controles y SINAI

Las infracciones de tránsito en rutas, caminos, autopistas, autovías o semiautopistas provinciales o nacionales que pasan por el partido de Luján, aunque crucen el ejido urbano, las juzga la Justicia Administrativa de Infracciones de Tránsito Provincial (Ley 13.927, art. 32). Por eso pueden no figurar entre las multas municipales: consultalas en InfraccionesBA, el sitio de la Provincia. Si la infracción fue en una ruta nacional y tu domicilio está en una jurisdicción adherida al sistema de cooperación interprovincial, podés pedir que la juzgue el juez de tu domicilio. Referencia: [infraccionesba.gba.gob.ar](https://infraccionesba.gba.gob.ar).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo vinculado a Luján, consultá multas pendientes antes de cerrar la operación. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas pendientes pueden aparecer al transferir el vehículo
- El comprador puede recibir una deuda que no estaba contemplada en el precio
- Consultar la patente antes de firmar evita costos y demoras administrativas


## Consulta web usada como referencia

- **Ingresá el dominio:** Escribí la patente del vehículo en el buscador de Patente.ar, con formato viejo o Mercosur.
- **Consulta por jurisdicción:** Patente.ar consulta las infracciones disponibles para Luján y las cruza con otras jurisdicciones integradas.
- **Revisá el detalle:** Cuando hay actas disponibles, vas a ver fecha, motivo, estado, monto informado y organismo emisor.
- **Usá el canal oficial:** Para pagar, pedir una liquidación o presentar descargo, seguí el canal oficial del Juzgado de Faltas Municipal de Luján.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Localidades relacionadas

- Luján
- Cortínez
- Olivera
- Open Door
- Carlos Keen
- Jáuregui
- Torres
- Lezica y Torrezuri


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas en Lanús por patente](https://patente.ar/multas-en-lanus)
- [Consultar multas en Lomas de Zamora por patente](https://patente.ar/multas-en-lomas-de-zamora)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en Luján por patente?

Ingresá el dominio en Patente.ar. Si la jurisdicción devuelve datos para Luján, vas a ver las infracciones disponibles y el organismo que interviene.

### ¿Qué organismo gestiona las multas en Luján?

Las actas municipales se canalizan por el Juzgado de Faltas Municipal de Luján. Las infracciones de rutas o controles provinciales y nacionales pueden corresponder a otra autoridad.

### ¿Puedo pagar multas de Luján online?

Luján publica accesos oficiales a impuestos, tasas, estacionamiento e iTrámites. Si la infracción pertenece a rutas nacionales o provinciales, consultá InfraccionesBA o el portal indicado por la autoridad emisora.

## Probar Luján en Playground

Para validar una consulta de multas en Luján, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Luján](https://patente.ar/multas-en-lujan)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
