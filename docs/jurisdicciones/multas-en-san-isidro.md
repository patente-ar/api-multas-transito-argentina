---
title: "API multas en San Isidro por patente"
description: "Documentacion para integrar consulta de multas de transito en San Isidro por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-san-isidro/
---

# API multas en San Isidro por patente

Cómo identificar al organismo que labró una multa en San Isidro, averiguar el importe y presentar un descargo.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-san-isidro`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-san-isidro`.

## Resumen local

Cómo consultar y pagar multas de tránsito en San Isidro: Juzgado Municipal, sede, horario, descargo y rutas en InfraccionesBA. Sitio oficial: sanisidro.gob.ar.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | San Isidro |
| Pagina publica | [patente.ar/multas-en-san-isidro](https://patente.ar/multas-en-san-isidro) |
| Slug publico | multas-en-san-isidro |
| Referencia de integracion | infracciones-san-isidro |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Juzgado Municipal de San Isidro |
| Host oficial | sanisidro.gob.ar |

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
Idempotency-Key: multas-en-san-isidro-demo-001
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
- Jurisdicción declarada para San Isidro y provincia asociada
- Organismo o autoridad que interviene en la infracción cuando el proveedor lo devuelve
- Fecha, motivo, estado y monto informado cuando la jurisdicción lo devuelve
- Canales oficiales publicados por la jurisdicción consultada

La disponibilidad efectiva por API puede depender del contrato, la fuente activa, el estado operativo del organismo y el flujo asincronico configurado para la cuenta.


## Fuente local y canales oficiales

- Organismo o fuente informativa: Juzgado Municipal de San Isidro
- Direccion publicada: 3 de Febrero 510
- Horario publicado: 9:00 a 13:00
- Sitio oficial: [sanisidro.gob.ar](https://www.sanisidro.gob.ar/)


## Contexto del organismo

InfraccionesBA publica el Juzgado Municipal de San Isidro para actas locales y el Juzgado Provincial San Isidro con asiento en General Pacheco para infracciones provinciales. Si una multa fue emitida por el Municipio de San Isidro, el trámite de pago, liquidación o descargo debe seguir el canal oficial indicado por el organismo emisor. Dirección y horario verificados el 25/11/2026 en InfraccionesBA.


## Pago online

No se confirmó un portal oficial único de pago online para todas las multas de San Isidro. Si existe liquidación digital, usá únicamente el enlace publicado por la Municipalidad de San Isidro, InfraccionesBA o el organismo emisor del acta.


## Pago presencial

InfraccionesBA publica el Juzgado Municipal de San Isidro en 3 de Febrero 510, con atención de lunes a viernes de 9:00 a 13:00 hs. Confirmá el medio de pago indicado en la notificación antes de concurrir.


## Pago voluntario o descuento

El pago voluntario o descuento por pronto pago depende de la liquidación oficial, la fecha de notificación y la normativa aplicable al acta concreta.


## Descargo

Si considerás que una multa en San Isidro fue mal labrada o tenés documentación para impugnarla, presentá el descargo por el canal oficial del Juzgado Municipal de San Isidro o por el medio indicado en la notificación.


## Pasos de descargo

- **Identificá el acta:** Reuní número de acta, dominio, fecha de infracción y organismo emisor.
- **Prepará la documentación:** Tené a mano DNI, licencia, cédula o título del vehículo y la prueba que respalde tu presentación.
- **Presentá el descargo:** Usá el canal oficial publicado por la Municipalidad de San Isidro o el que indique la notificación recibida.
- **Seguimiento:** Guardá constancia de la presentación y consultá el estado por número de expediente, acta o dominio.


## Plazos

Los plazos para pagar, adherir a pago voluntario o presentar descargo en San Isidro dependen de la notificación y de la normativa aplicable a la autoridad que emitió el acta. Usá siempre el plazo que figure en la liquidación oficial.


## Plazos operativos

- **Pago voluntario:** Si la autoridad lo habilita, el vencimiento y descuento aparecen en la liquidación oficial.
- **Descargo:** El plazo corre desde la notificación del acta o desde la fecha indicada por el organismo emisor.
- **Prescripción:** La prescripción depende del tipo de falta y de la normativa nacional, provincial o municipal aplicable.


## Rutas, controles y SINAI

Las infracciones de tránsito en rutas, caminos, autopistas, autovías o semiautopistas provinciales o nacionales que pasan por el partido de San Isidro, aunque crucen el ejido urbano, las juzga la Justicia Administrativa de Infracciones de Tránsito Provincial (Ley 13.927, art. 32). Por eso pueden no figurar entre las multas municipales: consultalas en InfraccionesBA, el sitio de la Provincia. Si la infracción fue en una ruta nacional y tu domicilio está en una jurisdicción adherida al sistema de cooperación interprovincial, podés pedir que la juzgue el juez de tu domicilio. Referencia: [infraccionesba.gba.gob.ar](https://infraccionesba.gba.gob.ar).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales o nacionales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo vinculado a San Isidro, consultá multas pendientes antes de cerrar la operación. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas pendientes pueden aparecer al transferir el vehículo
- El comprador puede recibir una deuda que no estaba contemplada en el precio
- Consultar la patente antes de firmar evita costos y demoras administrativas


## Consulta web usada como referencia

- **Identificá el acta:** Buscá el dominio, el número de acta y el organismo emisor en la notificación.
- **Revisá las fuentes disponibles:** Ingresá la patente para revisar las infracciones que informe Provincia de Buenos Aires. La cobertura depende de qué actas publique.
- **Revisá el detalle:** Compará el dominio, el lugar, la fecha y el organismo emisor con los datos de tu notificación.
- **Usá el canal oficial:** Para pagar, pedir una liquidación o presentar descargo, verificá siempre el canal oficial publicado por la Municipalidad de San Isidro.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Zonas de San Isidro

Esta guía aplica para infracciones de tránsito vinculadas con la jurisdicción local

- Zona urbana de San Isidro
- Accesos a San Isidro
- Calles y avenidas principales de San Isidro
- Rutas cercanas en Buenos Aires
- Barrios y parajes vinculados a San Isidro


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en La Plata por patente](https://patente.ar/multas-en-la-plata)
- [Consultar multas en Merlo por patente](https://patente.ar/multas-en-merlo)
- [Consultar multas en Necochea por patente](https://patente.ar/multas-en-necochea)
- [Consultar multas en Pilar por patente](https://patente.ar/multas-en-pilar)
- [Consultar multas en Alcira Gigena por patente](https://patente.ar/multas-en-alcira-gigena)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en San Isidro por patente?

Buscá por patente las actas que publique Provincia de Buenos Aires. Para confirmar las demás infracciones de San Isidro, consultá al organismo emisor.

### ¿Qué organismo gestiona las multas en San Isidro?

Depende de quién labró el acta. Las municipales las gestiona la Municipalidad de San Isidro; las infracciones en rutas provinciales o nacionales las juzga la Justicia Administrativa de Infracciones de Tránsito Provincial (Ley 13.927, art. 32) y se consultan en InfraccionesBA.

### ¿Puedo pagar multas de San Isidro online?

Usá solo canales oficiales publicados por la Municipalidad de San Isidro, InfraccionesBA o el organismo que figure en el acta.

## Probar San Isidro en Playground

Para validar una consulta de multas en San Isidro, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en San Isidro](https://patente.ar/multas-en-san-isidro)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
