---
title: "API multas en Colonia Tirolesa por patente"
description: "Documentacion para integrar consulta de multas de transito en Colonia Tirolesa por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-colonia-tirolesa/
---

# API multas en Colonia Tirolesa por patente

Cómo identificar al organismo que labró una multa en Colonia Tirolesa, averiguar el importe y presentar un descargo.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-colonia-tirolesa`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-colonia-tirolesa`.

## Resumen local

Cómo consultar y pagar multas de tránsito en Colonia Tirolesa: Tribunal de Faltas, horario y descargo. Sitio oficial: coloniatirolesa.gov.ar.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Colonia Tirolesa |
| Pagina publica | [patente.ar/multas-en-colonia-tirolesa](https://patente.ar/multas-en-colonia-tirolesa) |
| Slug publico | multas-en-colonia-tirolesa |
| Referencia de integracion | infracciones-colonia-tirolesa |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Tribunal de Faltas |
| Host oficial | coloniatirolesa.gov.ar |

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
Idempotency-Key: multas-en-colonia-tirolesa-demo-001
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
- Jurisdicción declarada para Colonia Tirolesa y provincia asociada
- Organismo o autoridad que interviene en la infracción cuando el proveedor lo devuelve
- Fecha, motivo, estado y monto informado cuando la jurisdicción lo devuelve
- Canales oficiales publicados por la jurisdicción consultada

La disponibilidad efectiva por API puede depender del contrato, la fuente activa, el estado operativo del organismo y el flujo asincronico configurado para la cuenta.


## Fuente local y canales oficiales

- Organismo o fuente informativa: Tribunal de Faltas
- Horario publicado: Lunes a viernes de 7:00 a 13:00
- Sitio oficial: [coloniatirolesa.gov.ar](https://coloniatirolesa.gov.ar/)


## Contexto del organismo

La Municipalidad de Colonia Tirolesa publica en su sitio oficial el Tribunal de Faltas, que aplica el Código de Faltas municipal. Si una multa fue emitida por el Municipio de Colonia Tirolesa, el trámite de pago, liquidación o descargo debe seguir el canal oficial indicado por el organismo emisor. Horario verificado el 25/11/2026 en coloniatirolesa.gov.ar.


## Pago online

No se confirmó un portal oficial único de pago online para todas las multas de Colonia Tirolesa. Si existe liquidación digital, usá únicamente el enlace publicado por la Municipalidad de Colonia Tirolesa, SINAI o el organismo emisor del acta.


## Pago presencial

La fuente oficial consultada no publica en forma suficiente un punto presencial único para todas las actas de Colonia Tirolesa. Presentate solo ante el canal indicado por la Municipalidad de Colonia Tirolesa o por la notificación recibida, con dominio, DNI y número de acta.


## Pago voluntario o descuento

El pago voluntario o descuento por pronto pago depende de la liquidación oficial, la fecha de notificación y la normativa aplicable al acta concreta.


## Descargo

Si considerás que una multa en Colonia Tirolesa fue mal labrada o tenés documentación para impugnarla, presentá el descargo por el canal oficial del Tribunal de Faltas de Colonia Tirolesa o por el medio indicado en la notificación.


## Pasos de descargo

- **Identificá el acta:** Reuní número de acta, dominio, fecha de infracción y organismo emisor.
- **Prepará la documentación:** Tené a mano DNI, licencia, cédula o título del vehículo y la prueba que respalde tu presentación.
- **Presentá el descargo:** Usá el canal oficial publicado por la Municipalidad de Colonia Tirolesa o el que indique la notificación recibida.
- **Seguimiento:** Guardá constancia de la presentación y consultá el estado por número de expediente, acta o dominio.


## Plazos

Los plazos para pagar, adherir a pago voluntario o presentar descargo en Colonia Tirolesa dependen de la notificación y de la normativa aplicable a la autoridad que emitió el acta. Usá siempre el plazo que figure en la liquidación oficial.


## Plazos operativos

- **Pago voluntario:** Si la autoridad lo habilita, el vencimiento y descuento aparecen en la liquidación oficial.
- **Descargo:** El plazo corre desde la notificación del acta o desde la fecha indicada por el organismo emisor.
- **Prescripción:** La prescripción depende del tipo de falta y de la normativa nacional, provincial o municipal aplicable.


## Rutas, controles y SINAI

Si la infracción fue labrada en rutas nacionales, provinciales o por una autoridad distinta al Tribunal de Faltas de Colonia Tirolesa, puede no tramitarse por el canal local de Colonia Tirolesa. En esos casos conviene consultar SINAI o el organismo emisor que figure en el acta. Referencia nacional: [SINAI](https://consultainfracciones.seguridadvial.gob.ar).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales o nacionales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo vinculado a Colonia Tirolesa, consultá multas pendientes antes de cerrar la operación. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas pendientes pueden aparecer al transferir el vehículo
- El comprador puede recibir una deuda que no estaba contemplada en el precio
- Consultar la patente antes de firmar evita costos y demoras administrativas


## Consulta web usada como referencia

- **Identificá el acta:** Buscá el dominio, el número de acta y el organismo emisor en la notificación.
- **Revisá las fuentes disponibles:** Al ingresar una patente, el informe muestra las actas que devuelven las fuentes disponibles. Un resultado vacío no acredita libre deuda.
- **Revisá el detalle:** Compará el dominio, el lugar, la fecha y el organismo emisor con los datos de tu notificación.
- **Usá el canal oficial:** Para pagar, pedir una liquidación o presentar descargo, verificá siempre el canal oficial publicado por la Municipalidad de Colonia Tirolesa.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Zonas de Colonia Tirolesa

Esta guía aplica para infracciones de tránsito vinculadas con la jurisdicción local

- Zona urbana de Colonia Tirolesa
- Accesos a Colonia Tirolesa
- Calles y avenidas principales de Colonia Tirolesa
- Rutas cercanas en Córdoba
- Barrios y parajes vinculados a Colonia Tirolesa


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Alcira Gigena por patente](https://patente.ar/multas-en-alcira-gigena)
- [Consultar multas en Alpa Corral por patente](https://patente.ar/multas-en-alpa-corral)
- [Consultar multas en Alta Gracia por patente](https://patente.ar/multas-en-alta-gracia)
- [Consultar multas en Arias por patente](https://patente.ar/multas-en-arias)
- [Consultar multas en Canals por patente](https://patente.ar/multas-en-canals)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en Colonia Tirolesa por patente?

Consultá al organismo que figura en la notificación con el dominio y, si lo tenés, el número de acta. Un informe sin resultados no descarta multas en Colonia Tirolesa.

### ¿Qué organismo gestiona las multas en Colonia Tirolesa?

Depende de quién labró el acta. Las municipales las gestiona la Municipalidad de Colonia Tirolesa; las infracciones de rutas o controles nacionales pueden corresponder a SINAI u otra autoridad.

### ¿Puedo pagar multas de Colonia Tirolesa online?

Usá solo canales oficiales publicados por la Municipalidad de Colonia Tirolesa, SINAI o el organismo que figure en el acta.

## Probar Colonia Tirolesa en Playground

Para validar una consulta de multas en Colonia Tirolesa, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Colonia Tirolesa](https://patente.ar/multas-en-colonia-tirolesa)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
