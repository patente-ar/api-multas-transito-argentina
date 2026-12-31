---
title: "API multas en Villa Mercedes por patente"
description: "Documentacion para integrar consulta de multas de transito en Villa Mercedes por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-villa-mercedes/
---

# API multas en Villa Mercedes por patente

Cómo identificar al organismo que labró una multa en Villa Mercedes, averiguar el importe y presentar un descargo.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-villa-mercedes`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-villa-mercedes`.

## Resumen local

Cómo consultar y pagar multas de tránsito en Villa Mercedes. Revisá el organismo emisor antes de pagar o presentar un descargo.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Villa Mercedes |
| Pagina publica | [patente.ar/multas-en-villa-mercedes](https://patente.ar/multas-en-villa-mercedes) |
| Slug publico | multas-en-villa-mercedes |
| Referencia de integracion | infracciones-villa-mercedes |
| Ultima actualizacion | 2026-12-27 |
| Organismo o fuente | Tribunal Municipal de Faltas de Villa Mercedes |
| Host oficial | villamercedes.gov.ar |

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
Idempotency-Key: multas-en-villa-mercedes-demo-001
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
- Jurisdicción Villa Mercedes y provincia San Luis
- Organismo emisor cuando el proveedor lo informa
- Fecha, motivo, estado y monto cuando están disponibles
- Separación entre actas municipales y controles de otras jurisdicciones

La disponibilidad efectiva por API puede depender del contrato, la fuente activa, el estado operativo del organismo y el flujo asincronico configurado para la cuenta.


## Fuente local y canales oficiales

- Organismo o fuente informativa: Tribunal Municipal de Faltas de Villa Mercedes
- Direccion publicada: Av. Mitre 1025, Villa Mercedes, San Luis
- Horario publicado: Confirmar días y horarios en el sitio oficial municipal
- Telefono o canal publicado: 02657 422112 / 422121 / 423155
- Sitio oficial: [villamercedes.gov.ar](https://www.villamercedes.gov.ar/)


## Contexto del organismo

La Municipalidad de Villa Mercedes exige libre deuda del Tribunal Municipal de Faltas para trámites como la licencia de conducir. Confirmá ante el municipio qué dependencia interviene en el acta antes de pagar o presentar documentación.


## Pago online

Usá únicamente enlaces publicados por la Municipalidad de Villa Mercedes o por el organismo emisor. Patente.ar no fabrica enlaces de pago.


## Pago presencial

Confirmá ante la Municipalidad de Villa Mercedes la dependencia, documentación y medio de pago aplicables al acta concreta.


## Pago voluntario o descuento

El pago voluntario y sus plazos dependen de la liquidación oficial y del estado de cada expediente.


## Descargo

Presentá el descargo ante el organismo que emitió el acta y dentro del plazo indicado en la notificación o liquidación oficial.


## Pasos de descargo

- **Identificá el acta:** Reuní número de acta, dominio, fecha y autoridad emisora.
- **Prepará la prueba:** Adjuntá DNI, cédula o título y la documentación que respalde tu presentación.
- **Presentá el descargo:** Usá el canal oficial del Tribunal Municipal de Faltas o el indicado por la autoridad emisora.
- **Guardá la constancia:** Conservá el comprobante y el número de expediente para hacer seguimiento.


## Plazos

Los plazos para pagar o presentar un descargo dependen de la notificación y de la normativa aplicable al acta.


## Plazos operativos

- **Pago voluntario:** El vencimiento y el eventual descuento deben figurar en la liquidación oficial.
- **Descargo:** Presentalo dentro del plazo que informe la autoridad interviniente.
- **Prescripción:** Depende del tipo de falta y de la normativa municipal, provincial o nacional aplicable.


## Rutas, controles y SINAI

Las infracciones labradas en rutas o por autoridades provinciales y nacionales pueden tramitarse fuera del municipio. Revisá el organismo emisor y, cuando corresponda, consultá SINAI. Referencia nacional: [SINAI](https://consultainfracciones.seguridadvial.gob.ar).


## Controles frecuentes

- Controles en rutas nacionales
- Controles provinciales
- Foto-radares de otra autoridad



## Compra venta y riesgo operativo

Antes de comprar o vender un vehículo vinculado con Villa Mercedes, revisá las infracciones disponibles y confirmá cualquier deuda ante el organismo emisor.


## Puntos a revisar antes de operar

- Una multa pendiente puede aparecer durante trámites registrales
- La autoridad emisora determina el canal de regularización
- Consultar antes de firmar reduce demoras y costos imprevistos


## Consulta web usada como referencia

- **Identificá el acta:** Buscá el dominio, el número de acta y el organismo emisor en la notificación.
- **Revisá las fuentes disponibles:** Al ingresar una patente, el informe muestra las actas que devuelven las fuentes disponibles. Un resultado vacío no acredita libre deuda.
- **Revisá el organismo:** Compará el dominio, el lugar, la fecha y el organismo emisor con los datos de tu notificación.
- **Continuá por el canal oficial:** Para pagar o presentar un descargo, usá el canal que publique la Municipalidad de Villa Mercedes o el organismo que figure en el acta.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Zonas de Villa Mercedes

La autoridad emisora define dónde se tramita cada infracción

- Centro
- La Ribera
- Accesos a Villa Mercedes
- Calles y avenidas municipales


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en San Luis por patente](https://patente.ar/multas-en-san-luis)
- [Consultar multas en Villa María por patente](https://patente.ar/multas-en-villa-maria)
- [Consultar multas en Mendoza Ciudad por patente](https://patente.ar/multas-en-mendoza-ciudad)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en Villa Mercedes por patente?

Consultá al organismo que figura en la notificación con el dominio y, si lo tenés, el número de acta. Un informe sin resultados no descarta multas en Villa Mercedes.

### ¿Qué organismo gestiona las multas de Villa Mercedes?

Las actas municipales se tramitan ante la autoridad de faltas local. Las infracciones provinciales o nacionales pueden corresponder a otro organismo.

### ¿Puedo pagar una multa de Villa Mercedes online?

Usá sólo el canal publicado por la Municipalidad de Villa Mercedes o por la autoridad que figure en el acta.

## Probar Villa Mercedes en Playground

Para validar una consulta de multas en Villa Mercedes, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Villa Mercedes](https://patente.ar/multas-en-villa-mercedes)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
