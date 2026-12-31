---
title: "API multas en Tigre por patente"
description: "Documentacion para integrar consulta de multas de transito en Tigre por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-tigre/
---

# API multas en Tigre por patente

Cómo identificar al organismo que labró una multa en Tigre, averiguar el importe y presentar un descargo.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-tigre`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-tigre`.

## Resumen local

Cómo consultar y pagar multas de tránsito en Tigre: Subsecretaría de Faltas, descargo y rutas en InfraccionesBA. Sitio oficial: tigre.gob.ar.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Tigre |
| Pagina publica | [patente.ar/multas-en-tigre](https://patente.ar/multas-en-tigre) |
| Slug publico | multas-en-tigre |
| Referencia de integracion | infracciones-tigre |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Subsecretaría de Faltas de Tigre |
| Host oficial | tigre.gob.ar |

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
Idempotency-Key: multas-en-tigre-demo-001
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

- Organismo o fuente informativa: Subsecretaría de Faltas de Tigre
- Direccion publicada: Av. Crisólogo Larralde 2257 (esquina Pueyrredón), Tigre
- Horario publicado: Lunes a viernes de 8:00 a 14:00
- Telefono o canal publicado: 4512-4250
- Sitio oficial: [tigre.gob.ar](https://www.tigre.gob.ar/)


## Contexto del organismo

Tigre publica canales oficiales para consultas de infracciones, pago y gestiones ante su Subsecretaría de Faltas. Las actas locales se gestionan por el municipio. Dirección y horario verificados el 25/11/2026 en tigre.gob.ar; teléfono, en InfraccionesBA.


## Pago online

Tigre publica canales digitales municipales para consultas y pagos de infracciones. Para controles provinciales o nacionales, usá el portal indicado por el organismo emisor.


## Pago presencial

Las actas municipales se gestionan ante la Subsecretaría de Faltas o por los canales de atención oficiales de Tigre. Llevá dominio, DNI y número de acta.


## Pago voluntario o descuento

El pago voluntario depende de la liquidación oficial y del estado del acta.


## Descargo

Si considerás que una multa en Tigre fue mal labrada o tenés documentación para impugnarla, presentá el descargo por el canal oficial de la Subsecretaría de Faltas de Tigre.


## Pasos de descargo

- **Identificá el acta:** Reuní número de acta, dominio, fecha de infracción y organismo emisor.
- **Prepará la documentación:** Tené a mano DNI, licencia, cédula o título del vehículo y la prueba que respalde tu presentación.
- **Presentá el descargo:** Usá el canal oficial de la Subsecretaría de Faltas de Tigre o el que indique la notificación recibida.
- **Seguimiento:** Guardá constancia de la presentación y consultá el estado por el número de expediente o acta.


## Plazos

Los plazos para pagar, adherir a pago voluntario o presentar descargo dependen de la notificación y de la normativa aplicable a la autoridad que emitió el acta. Para Tigre, usá siempre el plazo que figure en el acta o liquidación oficial.


## Plazos operativos

- **Pago voluntario:** Si la autoridad lo habilita, el vencimiento y descuento aparecen en la liquidación oficial.
- **Descargo:** El plazo corre desde la notificación del acta o desde la fecha indicada por el organismo emisor.
- **Prescripción:** La prescripción depende del tipo de falta y de la normativa nacional, provincial o municipal aplicable.


## Rutas, controles y SINAI

Las infracciones de tránsito en rutas, caminos, autopistas, autovías o semiautopistas provinciales o nacionales que pasan por el partido de Tigre, aunque crucen el ejido urbano, las juzga la Justicia Administrativa de Infracciones de Tránsito Provincial (Ley 13.927, art. 32). Por eso pueden no figurar entre las multas municipales: consultalas en InfraccionesBA, el sitio de la Provincia. Si la infracción fue en una ruta nacional y tu domicilio está en una jurisdicción adherida al sistema de cooperación interprovincial, podés pedir que la juzgue el juez de tu domicilio. Referencia: [infraccionesba.gba.gob.ar](https://infraccionesba.gba.gob.ar).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo vinculado a Tigre, consultá multas pendientes antes de cerrar la operación. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas pendientes pueden aparecer al transferir el vehículo
- El comprador puede recibir una deuda que no estaba contemplada en el precio
- Consultar la patente antes de firmar evita costos y demoras administrativas


## Consulta web usada como referencia

- **Identificá el acta:** Buscá el dominio, el número de acta y el organismo emisor en la notificación.
- **Revisá las fuentes disponibles:** Ingresá la patente para revisar las infracciones que informe Provincia de Buenos Aires. La cobertura depende de qué actas publique.
- **Revisá el detalle:** Compará el dominio, el lugar, la fecha y el organismo emisor con los datos de tu notificación.
- **Usá el canal oficial:** Para pagar, pedir una liquidación o presentar descargo, seguí el canal oficial de la Subsecretaría de Faltas de Tigre.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Localidades relacionadas

- Tigre Centro
- Don Torcuato
- General Pacheco
- Benavídez
- Nordelta
- Rincón de Milberg
- El Talar
- Ricardo Rojas
- Dique Luján
- Delta de Tigre


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas en Lanús por patente](https://patente.ar/multas-en-lanus)
- [Consultar multas en Lomas de Zamora por patente](https://patente.ar/multas-en-lomas-de-zamora)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en Tigre por patente?

Buscá por patente las actas que publique Provincia de Buenos Aires. Para confirmar las demás infracciones de Tigre, consultá al organismo emisor.

### ¿Qué organismo gestiona las multas en Tigre?

Las actas municipales se canalizan por la Subsecretaría de Faltas de Tigre. Las infracciones de rutas o controles provinciales y nacionales pueden corresponder a otra autoridad.

### ¿Puedo pagar multas de Tigre online?

Tigre publica canales digitales municipales para consultas y pagos de infracciones. Para controles provinciales o nacionales, usá el portal indicado por el organismo emisor.

## Probar Tigre en Playground

Para validar una consulta de multas en Tigre, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Tigre](https://patente.ar/multas-en-tigre)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
