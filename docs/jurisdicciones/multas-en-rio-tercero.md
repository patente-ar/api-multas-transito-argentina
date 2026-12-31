---
title: "API multas en Río Tercero por patente"
description: "Documentacion para integrar consulta de multas de transito en Río Tercero por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-rio-tercero/
---

# API multas en Río Tercero por patente

Qué organismo resuelve las multas de tránsito en Río Tercero, cómo pagarlas, dónde presentar un descargo y qué plazos rigen.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-rio-tercero`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-rio-tercero`.

## Resumen local

Cómo consultar y pagar multas de tránsito en Río Tercero. Juzgado de Faltas Municipal, descargo, multas de la Policía Caminera en Rentas Córdoba y SINAI.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Río Tercero |
| Pagina publica | [patente.ar/multas-en-rio-tercero](https://patente.ar/multas-en-rio-tercero) |
| Slug publico | multas-en-rio-tercero |
| Referencia de integracion | infracciones-rio-tercero |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Juzgado de Faltas Municipal de Río Tercero |
| Host oficial | riotercero.gob.ar |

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
Idempotency-Key: multas-en-rio-tercero-demo-001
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

- Organismo o fuente informativa: Juzgado de Faltas Municipal de Río Tercero
- Telefono o canal publicado: 420431 (conmutador municipal), interno 148
- Sitio oficial: [riotercero.gob.ar](https://www.riotercero.gob.ar)


## Contexto del organismo

El Juzgado de Faltas Municipal de Río Tercero gestiona las infracciones de tránsito cometidas dentro del ejido urbano de la ciudad. En las rutas controla la Policía Caminera de Córdoba, con la Ley provincial de tránsito 8560. Si preferís evitar la fila, consultá tus multas en Río Tercero online desde Patente.ar antes de acercarte.


## Pago online

No encontramos un medio oficial de pago en línea para las multas de Río Tercero. Si tu acta indica uno, usá solo ese canal; si no, pagá donde indique la notificación.


## Pago presencial

El pago presencial de multas en Río Tercero se realiza en el Juzgado de Faltas Municipal en el horario de atención. Verificá las modalidades vigentes.


## Pago voluntario o descuento

No encontramos una norma publicada que fije un descuento por pronto pago en Río Tercero. Si tu acta lo ofrece, el porcentaje y el vencimiento figuran en la notificación.


## Descargo

Si considerás que una multa fue mal labrada o tenés argumentos para impugnarla, podés presentar un descargo ante Juzgado de Faltas Municipal. Antes de ir, consultá tus multas en Río Tercero desde Patente.ar para tener el detalle de cada acta. El procedimiento general es:


## Pasos de descargo

- **Presentarte dentro del plazo:** Presentá el descargo dentro del plazo que indique la notificación del acta.
- **Reunir la documentación:** Llevá copia del acta de infracción, DNI, licencia de conducir y toda la documentación que respalde tu descargo.
- **Presentar el escrito:** Podés redactar el descargo por escrito explicando los motivos y presentarlo en mesa de entradas de Juzgado de Faltas Municipal.
- **Resolución:** Juzgado de Faltas Municipal evaluará tu descargo y emitirá una resolución. En caso de rechazo, podés apelar ante la instancia correspondiente.


## Plazos

Las multas de tránsito en Río Tercero siguen los plazos establecidos por la normativa municipal vigente y la Ley Nacional 24.449.


## Plazos operativos

- **Plazo para presentar descargo:** El que indique la notificación del acta.
- **Prescripción:** La prescripción depende del tipo de falta y de la normativa nacional, provincial o municipal aplicable.


## Rutas, controles y SINAI

En las rutas provinciales y nacionales que cruzan Córdoba controla la Policía Caminera con la Ley provincial de tránsito 8560. Si te labraron el acta en una ruta que pasa por Río Tercero, puede ser de esa autoridad y no figurar en el Juzgado de Faltas municipal; las multas de la Caminera se pagan en Rentas Córdoba. El organismo emisor figura en el acta; si esa jurisdicción está adherida al sistema nacional, podés consultarla en SINAI. Referencia: [www.rentascordoba.gob.ar](https://www.rentascordoba.gob.ar/emisiontributaria/ver-y-pagar/caminera).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo en Río Tercero, es fundamental verificar que no tenga multas de tránsito pendientes. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas en situación regular no frenan la transferencia en el Registro
- En la consulta por patente pueden aparecer multas que el vendedor no declaró
- Verificar multas antes de la compra evita sorpresas y gastos no previstos


## Consulta web usada como referencia

- **Ingresá el dominio:** Escribí la patente del vehículo en el buscador de Patente.ar (formato viejo o nuevo: ABC123 o AB123CD).
- **Verificación automática:** Nuestro sistema consulta en tiempo real las infracciones registradas en Juzgado de Faltas Municipal de Río Tercero, Córdoba.
- **Revisá el resultado:** Vas a ver el detalle de cada acta o boleta: fecha, tipo de infracción, monto y estado de pago.
- **Descargá tu informe:** Podés descargar un informe completo con todas las multas del vehículo en Río Tercero y otros municipios.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Barrios y zonas de Río Tercero

Esta guía aplica para infracciones de tránsito en toda la ciudad

- Centro
- Barrio Cabero
- Barrio Castagnino
- Barrio Belgrano


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas en Lanús por patente](https://patente.ar/multas-en-lanus)
- [Consultar multas en Lomas de Zamora por patente](https://patente.ar/multas-en-lomas-de-zamora)


## Preguntas frecuentes para integradores

### ¿Cómo puedo saber si tengo multas en Río Tercero?

Podés consultar si tu vehículo tiene multas de tránsito en Río Tercero ingresando la patente en Patente.ar. Nuestro sistema verifica automáticamente las infracciones registradas en Juzgado de Faltas Municipal y te muestra el detalle de cada acta pendiente.

### ¿Qué necesito para consultar multas en Río Tercero?

Solo necesitás el número de patente (dominio) del vehículo. Aceptamos tanto el formato de patente vieja (ABC123) como el formato nuevo Mercosur (AB123CD).

### ¿Cómo consultar multas en Río Tercero por DNI?

Sí. El sistema municipal (riotercero.sigein.net) busca por patente o por documento. Las multas de la Policía Caminera están en Rentas Córdoba, que también busca por DNI. En Patente.ar la búsqueda es por patente.

## Probar Río Tercero en Playground

Para validar una consulta de multas en Río Tercero, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Río Tercero](https://patente.ar/multas-en-rio-tercero)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
