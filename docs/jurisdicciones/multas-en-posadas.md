---
title: "API multas en Posadas por patente"
description: "Documentacion para integrar consulta de multas de transito en Posadas por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-posadas/
---

# API multas en Posadas por patente

Qué organismo resuelve las multas de tránsito en Posadas, cómo pagarlas, dónde presentar un descargo, cómo funciona el estacionamiento medido y qué plazos rigen.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-posadas`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-posadas`.

## Resumen local

Cómo consultar y pagar multas de tránsito en Posadas. Tribunal Municipal de Faltas con consulta oficial por dominio, descargo y audiencia.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Posadas |
| Pagina publica | [patente.ar/multas-en-posadas](https://patente.ar/multas-en-posadas) |
| Slug publico | multas-en-posadas |
| Referencia de integracion | infracciones-posadas |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Tribunal Municipal de Faltas de Posadas |
| Host oficial | posadas.gov.ar |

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
Idempotency-Key: multas-en-posadas-demo-001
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

- Verificación de infracciones de tránsito pendientes
- Detalle de cada acta o boleta
- Fecha y tipo de infracción
- Monto de la multa en Unidades Fijas (UF)
- Estado de pago y vencimientos

La disponibilidad efectiva por API puede depender del contrato, la fuente activa, el estado operativo del organismo y el flujo asincronico configurado para la cuenta.


## Fuente local y canales oficiales

- Organismo o fuente informativa: Tribunal Municipal de Faltas de Posadas
- Direccion publicada: San Martín 1555, Posadas
- Sitio oficial: [posadas.gov.ar](https://posadas.gov.ar/)


## Contexto del organismo

El Tribunal Municipal de Faltas de Posadas está integrado por varios Juzgados de Faltas que gestionan las infracciones de tránsito cometidas en la Capital de Misiones. Cuenta con sistema de consulta online por dominio y autogestión de pagos. Si preferís evitar la fila, consultá tus multas en Posadas online desde Patente.ar antes de acercarte.


## Pago online

Posadas habilita la consulta y pago online de multas a través de sistema.posadas.gov.ar. Podés consultar por dominio, solicitar Informe de Infracciones y abonar con tarjeta. Disponible las 24 hs.


## Pago presencial

Podés acercarte al Juzgado de Faltas correspondiente al acta y abonar en Tesorería Municipal en los horarios de atención. El pago también se acepta en bancos y entidades habilitadas con la boleta correspondiente.


## Pago voluntario o descuento

El pago voluntario antes de la sentencia tiene un descuento de hasta el 50 % del mínimo de la multa (Ordenanza X – N.º 19, art. 52).


## Descargo

Si considerás que una multa fue mal labrada o tenés argumentos para impugnarla, podés presentar un descargo ante los Juzgados de Faltas de Posadas. Antes de ir, consultá tus multas en Posadas desde Patente.ar para tener el detalle de cada acta. El procedimiento general es:


## Pasos de descargo

- **Presentarte dentro del plazo:** El acta indica el plazo para presentar el descargo y ofrecer pruebas ante el Tribunal de Faltas, en San Martín 1555. Si el juzgado admite la causa, te cita a la audiencia de juicio, con cinco días hábiles para comparecer, defenderte y ofrecer pruebas (Ordenanza X – N.º 19, arts. 57, 74 y 80).
- **Reunir la documentación:** Llevá copia del acta de infracción, DNI, licencia de conducir y toda la documentación que respalde tu descargo.
- **Presentar el escrito:** Podés redactar el descargo por escrito explicando los motivos y presentarlo en mesa de entradas de los Juzgados de Faltas de Posadas.
- **Resolución:** los Juzgados de Faltas de Posadas evaluará tu descargo y emitirá una resolución. En caso de rechazo, podés apelar ante la instancia correspondiente.


## Plazos

Las multas de tránsito en Posadas siguen los plazos establecidos por la normativa municipal vigente y la Ley Nacional 24.449.


## Plazos operativos

- **Plazo para presentar descargo:** El que indique el acta. Para la audiencia de juicio, cinco días hábiles desde la citación (Ordenanza X – N.º 19, arts. 57, 74 y 80).
- **Prescripción de la infracción:** 2 años para faltas leves y 5 años para faltas graves (Ley Nacional 24.449, art. 89).
- **Prescripción de la multa firme:** 5 años desde que queda firme la resolución para faltas graves (Ley Nacional 24.449).


## Rutas, controles y SINAI

En Misiones, la Policía de la Provincia es autoridad de aplicación y comprobación de la ley provincial de tránsito (Ley XVIII – N.° 29). Si te labró el acta en una ruta que pasa por Posadas, puede no figurar en el Tribunal de Faltas municipal. El organismo emisor figura en el acta; si esa jurisdicción está adherida al sistema nacional, podés consultarla en SINAI. Referencia nacional: [SINAI](https://consultainfracciones.seguridadvial.gob.ar).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo en Posadas, es fundamental verificar que no tenga multas de tránsito pendientes. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas en situación regular no frenan la transferencia en el Registro
- En la consulta por patente pueden aparecer multas que el vendedor no declaró
- Verificar multas antes de la compra evita sorpresas y gastos no previstos


## Consulta web usada como referencia

- **Ingresá el dominio:** Escribí la patente del vehículo en el buscador de Patente.ar (formato viejo o nuevo: ABC123 o AB123CD).
- **Verificación automática:** Nuestro sistema consulta en tiempo real las infracciones registradas en Juzgados de Faltas de Posadas de Posadas, Misiones.
- **Revisá el resultado:** Vas a ver el detalle de cada acta o boleta: fecha, tipo de infracción, monto y estado de pago.
- **Descargá tu informe:** Podés descargar un informe completo con todas las multas del vehículo en Posadas y otros municipios.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Barrios y zonas de Posadas

Esta guía aplica para infracciones de tránsito en toda la ciudad de Posadas

- Centro
- Villa Cabello
- Itaembé Miní
- Itaembé Guazú
- Garupá
- Miguel Lanús
- Villa Lanús


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas en Lanús por patente](https://patente.ar/multas-en-lanus)
- [Consultar multas en Lomas de Zamora por patente](https://patente.ar/multas-en-lomas-de-zamora)


## Preguntas frecuentes para integradores

### ¿Cómo puedo saber si tengo multas en Posadas?

Podés consultar si tu vehículo tiene multas de tránsito en Posadas ingresando la patente en Patente.ar. Nuestro sistema verifica automáticamente las infracciones registradas en Juzgados de Faltas de Posadas y te muestra el detalle de cada acta pendiente.

### ¿Qué necesito para consultar multas en Posadas?

Solo necesitás el número de patente (dominio) del vehículo. Aceptamos tanto el formato de patente vieja (ABC123) como el formato nuevo Mercosur (AB123CD).

### ¿Cómo consultar multas en Posadas por DNI?

No en el portal de la Municipalidad de Posadas, que busca las actas por dominio. Las fotomultas de rutas están en Monitoreo Vial, el portal de la Provincia, por dominio o por número de acta. En Patente.ar la búsqueda es por patente.

## Probar Posadas en Playground

Para validar una consulta de multas en Posadas, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Posadas](https://patente.ar/multas-en-posadas)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
