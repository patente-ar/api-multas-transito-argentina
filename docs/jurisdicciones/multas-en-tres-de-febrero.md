---
title: "API multas en Tres de Febrero por patente"
description: "Documentacion para integrar consulta de multas de transito en Tres de Febrero por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-tres-de-febrero/
---

# API multas en Tres de Febrero por patente

Cómo identificar al organismo que labró una multa en Tres de Febrero, averiguar el importe y presentar un descargo.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-tres-de-febrero`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-tres-de-febrero`.

## Resumen local

Cómo consultar y pagar multas de tránsito en Tres de Febrero. Juzgado de Faltas Municipal y plazos de descargo y prescripción.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Tres de Febrero |
| Pagina publica | [patente.ar/multas-en-tres-de-febrero](https://patente.ar/multas-en-tres-de-febrero) |
| Slug publico | multas-en-tres-de-febrero |
| Referencia de integracion | infracciones-tres-de-febrero |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Juzgado de Faltas Municipal de Tres de Febrero |
| Host oficial | tresdefebrero.gov.ar |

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
Idempotency-Key: multas-en-tres-de-febrero-demo-001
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

- Cómo revisar las infracciones municipales
- Dónde consultar el detalle de un acta
- Fecha y tipo de infracción
- Monto de la multa en Unidades Fijas (UF)
- Estado de pago y vencimientos

La disponibilidad efectiva por API puede depender del contrato, la fuente activa, el estado operativo del organismo y el flujo asincronico configurado para la cuenta.


## Fuente local y canales oficiales

- Organismo o fuente informativa: Juzgado de Faltas Municipal de Tres de Febrero
- Direccion publicada: Lisandro de la Torre 2034, Santos Lugares
- Horario publicado: Lunes a viernes de 8:00 a 14:00 hs
- Sitio oficial: [tresdefebrero.gov.ar](https://www.tresdefebrero.gov.ar)


## Contexto del organismo

El Juzgado de Faltas Municipal de Tres de Febrero es el organismo encargado de gestionar las infracciones de tránsito cometidas dentro del partido. Allí se pueden realizar descargos, consultar el estado de actas y gestionar el pago de multas de forma presencial.


## Pago online

La Municipalidad de Tres de Febrero publica en mistramites.tresdefebrero.gob.ar/multas una consulta de las infracciones de tránsito pendientes de pago, por patente o por DNI. Desde ahí podés pagarlas en línea antes del vencimiento para evitar recargos.


## Pago presencial

Podés acercarte al Juzgado de Faltas Municipal de Tres de Febrero en el horario de atención. Se aceptan pagos en efectivo y con tarjeta según las modalidades habilitadas por la Tesorería Municipal.


## Pago voluntario o descuento

Si reconocés la infracción y la pagás de forma voluntaria, la multa se reduce un 50% sobre el monto mínimo previsto para esa falta. Rige para las faltas a las normas de circulación en la vía pública (Ley nacional 24.449, art. 85, a la que adhiere la Ley provincial 13.927, y Decreto 532/09, Anexo III, art. 40). Si tu acta admite el pago voluntario, la notificación tiene que informártelo junto con los medios de pago (Ley 13.927, art. 35); el plazo figura ahí.


## Descargo

Si considerás que una multa fue mal labrada o tenés argumentos para impugnarla, podés presentar un descargo ante Juzgado de Faltas Municipal.


## Pasos de descargo

- **Presentarte dentro del plazo:** Según la reglamentación de la Ley 13.927 (Decreto 532/09, Anexo I, art. 35), tenés 30 días desde la notificación para el pago voluntario y, vencidos, 15 días para presentar el descargo. Revisá el plazo que figura en tu notificación.
- **Reunir la documentación:** Llevá copia del acta de infracción, DNI, licencia de conducir y toda la documentación que respalde tu descargo.
- **Presentar el escrito:** Podés redactar el descargo por escrito explicando los motivos y presentarlo en mesa de entradas de Juzgado de Faltas Municipal.
- **Resolución:** Juzgado de Faltas Municipal evaluará tu descargo y emitirá una resolución. En caso de rechazo, podés apelar ante la instancia correspondiente.


## Plazos

Las multas de tránsito en Tres de Febrero siguen los plazos establecidos por la normativa provincial (Ley 13.927 de la Provincia de Buenos Aires) y la ordenanza municipal vigente.


## Plazos operativos

- **Plazo para presentar descargo:** 15 días desde el vencimiento de los 30 días de pago voluntario (Decreto 532/09, Anexo I, art. 35).
- **Prescripción de la infracción:** 2 años para faltas leves y 5 años para faltas graves (Ley nacional 24.449, art. 89).
- **Prescripción de la multa firme:** 5 años para la sanción, sea la falta leve o grave (Ley nacional 24.449, art. 89).


## Rutas, controles y SINAI

Las infracciones de tránsito en rutas, caminos, autopistas, autovías o semiautopistas provinciales o nacionales que pasan por el partido de Tres de Febrero, aunque crucen el ejido urbano, las juzga la Justicia Administrativa de Infracciones de Tránsito Provincial (Ley 13.927, art. 32). Por eso pueden no figurar entre las multas municipales: consultalas en InfraccionesBA, el sitio de la Provincia. Si la infracción fue en una ruta nacional y tu domicilio está en una jurisdicción adherida al sistema de cooperación interprovincial, podés pedir que la juzgue el juez de tu domicilio. Referencia: [infraccionesba.gba.gob.ar](https://infraccionesba.gba.gob.ar).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo en Tres de Febrero, es fundamental verificar que no tenga multas de tránsito pendientes. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas en situación regular no frenan la transferencia en el Registro
- En la consulta por patente pueden aparecer multas que el vendedor no declaró
- Verificar multas antes de la compra evita sorpresas y gastos no previstos


## Consulta web usada como referencia

- **Identificá el acta:** Buscá el dominio, el número de acta y el organismo emisor en la notificación.
- **Revisá las fuentes disponibles:** Ingresá la patente para revisar las infracciones que informe SINAI. La cobertura depende de qué actas publique.
- **Revisá el resultado:** Compará el dominio, el lugar, la fecha y el organismo emisor con los datos de tu notificación.
- **Confirmá el importe:** Consultá las multas municipales en el sitio de trámites de Tres de Febrero.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Localidades relacionadas

- Caseros
- Ciudadela
- El Palomar
- Sáenz Peña
- Santos Lugares
- Loma Hermosa
- Villa Bosch
- José Ingenieros


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas en Lanús por patente](https://patente.ar/multas-en-lanus)
- [Consultar multas en Lomas de Zamora por patente](https://patente.ar/multas-en-lomas-de-zamora)


## Preguntas frecuentes para integradores

### ¿Cómo puedo saber si tengo multas en Tres de Febrero?

Buscá por patente las actas que publique SINAI. Para confirmar las demás infracciones de Tres de Febrero, consultá al organismo emisor.

### ¿Qué necesito para consultar multas en Tres de Febrero?

Solo necesitás el número de patente (dominio) del vehículo. Aceptamos tanto el formato de patente vieja (ABC123) como el formato nuevo Mercosur (AB123CD).

### ¿Cómo consultar multas en Tres de Febrero por DNI?

El portal municipal de Tres de Febrero admite consultas por DNI. En Patente.ar la búsqueda se hace por dominio.

## Probar Tres de Febrero en Playground

Para validar una consulta de multas en Tres de Febrero, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Tres de Febrero](https://patente.ar/multas-en-tres-de-febrero)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
