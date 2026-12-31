---
title: "API multas en Sáenz Peña por patente"
description: "Documentacion para integrar consulta de multas de transito en Sáenz Peña por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-saenz-pena/
---

# API multas en Sáenz Peña por patente

Qué organismo resuelve las multas de tránsito en Sáenz Peña, cómo pagarlas, dónde presentar un descargo y qué plazos rigen.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-saenz-pena`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-saenz-pena`.

## Resumen local

Cómo consultar y pagar multas de tránsito en Sáenz Peña. Juzgado de Faltas Municipal, descargo según ordenanza, SINAI provincial.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Sáenz Peña |
| Pagina publica | [patente.ar/multas-en-saenz-pena](https://patente.ar/multas-en-saenz-pena) |
| Slug publico | multas-en-saenz-pena |
| Referencia de integracion | infracciones-saenz-pena |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Juzgado de Faltas Municipal de Presidencia Roque Sáenz Peña |
| Host oficial | saenzpena.gob.ar |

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
Idempotency-Key: multas-en-saenz-pena-demo-001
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

- Organismo o fuente informativa: Juzgado de Faltas Municipal de Presidencia Roque Sáenz Peña
- Direccion publicada: Belgrano 702, Presidencia Roque Sáenz Peña, Chaco
- Horario publicado: 06:30 a 11:30 hs
- Sitio oficial: [saenzpena.gob.ar](https://saenzpena.gob.ar)


## Contexto del organismo

El Juzgado de Faltas Municipal de Presidencia Roque Sáenz Peña gestiona las infracciones de tránsito en el ejido urbano de la ciudad. Las infracciones en rutas son competencia de la autoridad provincial. Si preferís evitar la fila, consultá tus multas en Sáenz Peña online desde Patente.ar antes de acercarte.


## Pago online

El sitio oficial saenzpena.gob.ar enlaza la «Consulta de Infracciones» del Juzgado de Faltas Municipal en rsp.sigein.net, que también recibe descargos en línea.


## Pago presencial

El pago presencial se realiza en el Juzgado de Faltas Municipal en el horario de atención. Verificá las modalidades vigentes.


## Pago voluntario o descuento

No encontramos una norma publicada que fije un descuento por pronto pago en Sáenz Peña. Si tu acta lo ofrece, el porcentaje y el vencimiento figuran en la notificación.


## Descargo

Si considerás que una multa fue mal labrada o tenés argumentos para impugnarla, podés presentar un descargo ante Juzgado de Faltas Municipal. Antes de ir, consultá tus multas en Sáenz Peña desde Patente.ar para tener el detalle de cada acta. El procedimiento general es:


## Pasos de descargo

- **Presentarte dentro del plazo:** Presentá el descargo dentro del plazo que indique la notificación del acta. Podés hacerlo en línea en rsp.sigein.net o en el Juzgado de Faltas Municipal, Belgrano 702.
- **Reunir la documentación:** Llevá copia del acta de infracción, DNI, licencia de conducir y toda la documentación que respalde tu descargo.
- **Presentar el escrito:** Podés redactar el descargo por escrito explicando los motivos y presentarlo en mesa de entradas de Juzgado de Faltas Municipal.
- **Resolución:** Juzgado de Faltas Municipal evaluará tu descargo y emitirá una resolución. En caso de rechazo, podés apelar ante la instancia correspondiente.


## Plazos

Las multas de tránsito en Presidencia Roque Sáenz Peña siguen los plazos establecidos por la normativa municipal vigente y la Ley Nacional 24.449.


## Plazos operativos

- **Plazo para presentar descargo:** El que indique la notificación del acta.
- **Prescripción de la infracción:** 2 años para faltas leves y 5 años para faltas graves (Ley Nacional 24.449, art. 89).
- **Prescripción de la multa firme:** 5 años desde que queda firme la resolución para faltas graves (Ley Nacional 24.449).


## Rutas, controles y SINAI

Las infracciones en rutas provinciales o nacionales del Chaco las resuelve la Dirección de Juzgamiento Administrativo e Infracciones de Tránsito del Ministerio de Seguridad provincial. Si te labraron el acta en una ruta que pasa por Sáenz Peña, puede no figurar en el Juzgado de Faltas Municipal. El organismo emisor figura en el acta; si es de otra jurisdicción adherida al sistema nacional, podés consultarla en SINAI. Referencia: [policiacaminera.chaco.gov.ar](https://policiacaminera.chaco.gov.ar/consultas).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo en Sáenz Peña, es fundamental verificar que no tenga multas de tránsito pendientes. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas en situación regular no frenan la transferencia en el Registro
- En la consulta por patente pueden aparecer multas que el vendedor no declaró
- Verificar multas antes de la compra evita sorpresas y gastos no previstos


## Consulta web usada como referencia

- **Ingresá el dominio:** Escribí la patente del vehículo en el buscador de Patente.ar (formato viejo o nuevo: ABC123 o AB123CD).
- **Verificación automática:** Nuestro sistema consulta en tiempo real las infracciones registradas en Juzgado de Faltas Municipal de Presidencia Roque Sáenz Peña, Chaco.
- **Revisá el resultado:** Vas a ver el detalle de cada acta o boleta: fecha, tipo de infracción, monto y estado de pago.
- **Descargá tu informe:** Podés descargar un informe completo con todas las multas del vehículo en Sáenz Peña y otros municipios.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Barrios y zonas de Sáenz Peña

Esta guía aplica para infracciones de tránsito en toda la ciudad

- Centro
- Barrio Obrero
- Villa Mercedes
- Barrio Sarmiento


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas en Lanús por patente](https://patente.ar/multas-en-lanus)
- [Consultar multas en Lomas de Zamora por patente](https://patente.ar/multas-en-lomas-de-zamora)


## Preguntas frecuentes para integradores

### ¿Cómo puedo saber si tengo multas en Sáenz Peña?

Podés consultar si tu vehículo tiene multas de tránsito en Sáenz Peña ingresando la patente en Patente.ar. Nuestro sistema verifica automáticamente las infracciones registradas en Juzgado de Faltas Municipal y te muestra el detalle de cada acta pendiente.

### ¿Qué necesito para consultar multas en Sáenz Peña?

Solo necesitás el número de patente (dominio) del vehículo. Aceptamos tanto el formato de patente vieja (ABC123) como el formato nuevo Mercosur (AB123CD).

### ¿Cómo consultar multas en Sáenz Peña por DNI?

Sí, las fotomultas. El portal del juzgado municipal (rsp.sigein.net) busca por patente o por documento. Las de rutas están en la Policía Caminera del Chaco, por dominio o DNI. En Patente.ar la búsqueda es por patente.

## Probar Sáenz Peña en Playground

Para validar una consulta de multas en Sáenz Peña, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Sáenz Peña](https://patente.ar/multas-en-saenz-pena)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
