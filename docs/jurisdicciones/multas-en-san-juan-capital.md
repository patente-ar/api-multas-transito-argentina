---
title: "API multas en San Juan Capital por patente"
description: "Documentacion para integrar consulta de multas de transito en San Juan Capital por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-san-juan-capital/
---

# API multas en San Juan Capital por patente

Cómo identificar al organismo que labró una multa en San Juan Capital, averiguar el importe y presentar un descargo.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-san-juan-capital`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-san-juan-capital`.

## Resumen local

Cómo consultar y pagar multas de tránsito en San Juan Capital: Juzgado de Faltas Municipal, sede y descargo. Sitio oficial: municipiosanjuan.gob.ar.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | San Juan Capital |
| Pagina publica | [patente.ar/multas-en-san-juan-capital](https://patente.ar/multas-en-san-juan-capital) |
| Slug publico | multas-en-san-juan-capital |
| Referencia de integracion | infracciones-san-juan-capital |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Juzgado de Faltas Municipal |
| Host oficial | municipiosanjuan.gob.ar |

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
Idempotency-Key: multas-en-san-juan-capital-demo-001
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
- Jurisdicción declarada para San Juan Capital y provincia asociada
- Organismo o autoridad que interviene en la infracción cuando el proveedor lo devuelve
- Fecha, motivo, estado y monto informado cuando la jurisdicción lo devuelve
- Canales oficiales publicados por la jurisdicción consultada

La disponibilidad efectiva por API puede depender del contrato, la fuente activa, el estado operativo del organismo y el flujo asincronico configurado para la cuenta.


## Fuente local y canales oficiales

- Organismo o fuente informativa: Juzgado de Faltas Municipal
- Direccion publicada: 25 de Mayo 563 Este, San Juan
- Sitio oficial: [municipiosanjuan.gob.ar](https://municipiosanjuan.gob.ar/)


## Contexto del organismo

La Municipalidad de la Ciudad de San Juan publica el Juzgado de Faltas Municipal para las infracciones de tránsito municipales. Su sitio da dos horarios distintos, por eso esta ficha no muestra uno. Si una multa fue emitida por el Municipio de San Juan Capital, el trámite de pago, liquidación o descargo debe seguir el canal oficial indicado por el organismo emisor. Dirección verificada el 25/11/2026 en municipiosanjuan.gob.ar.


## Pago online

No se confirmó un portal oficial único de pago online para todas las multas de San Juan Capital. Si existe liquidación digital, usá únicamente el enlace publicado por la Municipalidad de la Ciudad de San Juan, SINAI o el organismo emisor del acta.


## Pago presencial

La fuente oficial consultada no publica en forma suficiente un punto presencial único para todas las actas de San Juan Capital. Presentate solo ante el canal indicado por la Municipalidad de la Ciudad de San Juan o por la notificación recibida, con dominio, DNI y número de acta.


## Pago voluntario o descuento

El pago voluntario o descuento por pronto pago depende de la liquidación oficial, la fecha de notificación y la normativa aplicable al acta concreta.


## Descargo

Si considerás que una multa en San Juan Capital fue mal labrada o tenés documentación para impugnarla, presentá el descargo por el canal oficial del Juzgado de Faltas Municipal de San Juan Capital o por el medio indicado en la notificación.


## Pasos de descargo

- **Identificá el acta:** Reuní número de acta, dominio, fecha de infracción y organismo emisor.
- **Prepará la documentación:** Tené a mano DNI, licencia, cédula o título del vehículo y la prueba que respalde tu presentación.
- **Presentá el descargo:** Usá el canal oficial publicado por la Municipalidad de la Ciudad de San Juan o el que indique la notificación recibida.
- **Seguimiento:** Guardá constancia de la presentación y consultá el estado por número de expediente, acta o dominio.


## Plazos

Los plazos para pagar, adherir a pago voluntario o presentar descargo en San Juan Capital dependen de la notificación y de la normativa aplicable a la autoridad que emitió el acta. Usá siempre el plazo que figure en la liquidación oficial.


## Plazos operativos

- **Pago voluntario:** Si la autoridad lo habilita, el vencimiento y descuento aparecen en la liquidación oficial.
- **Descargo:** El plazo corre desde la notificación del acta o desde la fecha indicada por el organismo emisor.
- **Prescripción:** La prescripción depende del tipo de falta y de la normativa nacional, provincial o municipal aplicable.


## Rutas, controles y SINAI

Si la infracción fue labrada en rutas nacionales, provinciales o por una autoridad distinta al Juzgado de Faltas Municipal de San Juan Capital, puede no tramitarse por el canal local de San Juan Capital. En esos casos conviene consultar SINAI o el organismo emisor que figure en el acta. Referencia nacional: [SINAI](https://consultainfracciones.seguridadvial.gob.ar).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales o nacionales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo vinculado a San Juan Capital, consultá multas pendientes antes de cerrar la operación. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas pendientes pueden aparecer al transferir el vehículo
- El comprador puede recibir una deuda que no estaba contemplada en el precio
- Consultar la patente antes de firmar evita costos y demoras administrativas


## Consulta web usada como referencia

- **Identificá el acta:** Buscá el dominio, el número de acta y el organismo emisor en la notificación.
- **Revisá las fuentes disponibles:** Al ingresar una patente, el informe muestra las actas que devuelven las fuentes disponibles. Un resultado vacío no acredita libre deuda.
- **Revisá el detalle:** Compará el dominio, el lugar, la fecha y el organismo emisor con los datos de tu notificación.
- **Usá el canal oficial:** Para pagar, pedir una liquidación o presentar descargo, verificá siempre el canal oficial publicado por la Municipalidad de la Ciudad de San Juan.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Zonas de San Juan Capital

Esta guía aplica para infracciones de tránsito vinculadas con la jurisdicción local

- Zona urbana de San Juan Capital
- Accesos a San Juan Capital
- Calles y avenidas principales de San Juan Capital
- Rutas cercanas en San Juan
- Barrios y parajes vinculados a San Juan Capital


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en San Juan por patente](https://patente.ar/multas-en-san-juan)
- [Consultar multas en Alcira Gigena por patente](https://patente.ar/multas-en-alcira-gigena)
- [Consultar multas en Alpa Corral por patente](https://patente.ar/multas-en-alpa-corral)
- [Consultar multas en Alta Gracia por patente](https://patente.ar/multas-en-alta-gracia)
- [Consultar multas en Arias por patente](https://patente.ar/multas-en-arias)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en San Juan Capital por patente?

Consultá al organismo que figura en la notificación con el dominio y, si lo tenés, el número de acta. Un informe sin resultados no descarta multas en San Juan Capital.

### ¿Qué organismo gestiona las multas en San Juan Capital?

Depende de quién labró el acta. Las municipales las gestiona la Municipalidad de la Ciudad de San Juan; las infracciones de rutas o controles nacionales pueden corresponder a SINAI u otra autoridad.

### ¿Puedo pagar multas de San Juan Capital online?

Usá solo canales oficiales publicados por la Municipalidad de la Ciudad de San Juan, SINAI o el organismo que figure en el acta.

## Probar San Juan Capital en Playground

Para validar una consulta de multas en San Juan Capital, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en San Juan Capital](https://patente.ar/multas-en-san-juan-capital)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
