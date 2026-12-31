---
title: "API multas en Chaco por patente"
description: "Documentacion para integrar consulta de multas de transito en Chaco por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-chaco/
---

# API multas en Chaco por patente

Qué organismo resuelve las multas de tránsito en Chaco, cómo pagarlas, dónde presentar un descargo y qué plazos rigen.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-chaco`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-chaco`.

## Resumen local

Cómo consultar y pagar multas de tránsito en Chaco: Policía Caminera, Dirección Provincial de Tránsito, juzgados municipales, 50% por pago voluntario y SINAI.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Chaco |
| Pagina publica | [patente.ar/multas-en-chaco](https://patente.ar/multas-en-chaco) |
| Slug publico | multas-en-chaco |
| Referencia de integracion | infracciones-chaco |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Dirección Provincial de Tránsito del Chaco |
| Host oficial | chaco.gob.ar |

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
Idempotency-Key: multas-en-chaco-demo-001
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

- Organismo o fuente informativa: Dirección Provincial de Tránsito del Chaco
- Telefono o canal publicado: 4453829 (Dirección de Juzgamiento Administrativo e Infracciones de Tránsito)
- Sitio oficial: [chaco.gob.ar](https://chaco.gob.ar)


## Contexto del organismo

La Dirección Provincial de Tránsito de la Provincia del Chaco junto con los Juzgados de Faltas Municipales de cada localidad gestionan las infracciones de tránsito en el territorio chaqueño. Las infracciones en rutas, caminos, autopistas y autovías provinciales o nacionales las resuelve la Dirección de Juzgamiento Administrativo e Infracciones de Tránsito de la Provincia. Si preferís evitar la fila, consultá tus multas en Chaco online desde Patente.ar antes de acercarte.


## Pago online

La Policía Caminera del Chaco publica la consulta y el pago de multas de tránsito en policiacaminera.chaco.gov.ar/consultas. Si el acta es de un juzgado municipal, pagá donde indique la notificación.


## Pago presencial

El pago presencial se realiza en la sede de la Dirección Provincial de Tránsito o en el Juzgado de Faltas Municipal correspondiente al lugar de la infracción.


## Pago voluntario o descuento

La Ley provincial 949-T adopta la Ley Nacional de Tránsito 24.449. Si la infracción es a una norma de circulación y la reconocés en forma voluntaria, podés pagar la multa con una reducción del 50 %, y ese pago tiene los efectos de una sanción firme (art. 85, inc. a). En las actas municipales, el porcentaje y el vencimiento figuran en la notificación.


## Descargo

Si considerás que una multa fue mal labrada o tenés argumentos para impugnarla, podés presentar un descargo ante el organismo competente. Antes de ir, consultá tus multas en la Provincia del Chaco desde Patente.ar para tener el detalle de cada acta. El procedimiento general es:


## Pasos de descargo

- **Presentarte dentro del plazo:** Presentá el descargo en el lugar y el plazo que indique el acta. Según la ley provincial de tránsito, ese plazo no puede ser menor de cinco días hábiles (Ley 949-T, art. 69, inc. i).
- **Reunir la documentación:** Llevá copia del acta de infracción, DNI, licencia de conducir y toda la documentación que respalde tu descargo.
- **Presentar el escrito:** Podés redactar el descargo por escrito explicando los motivos y presentarlo en mesa de entradas del organismo competente.
- **Resolución:** el organismo competente evaluará tu descargo y emitirá una resolución. En caso de rechazo, podés apelar ante la instancia correspondiente.


## Plazos

Las multas de tránsito en la Provincia del Chaco siguen los plazos establecidos por la normativa provincial vigente y la Ley Nacional 24.449.


## Plazos operativos

- **Plazo para presentar descargo:** El que indique el acta; nunca menos de cinco días hábiles (Ley 949-T, art. 69, inc. i).
- **Prescripción de la infracción:** 2 años para faltas leves y 5 años para faltas graves (Ley Nacional 24.449, art. 89).
- **Prescripción de la multa firme:** 5 años desde que queda firme la resolución para faltas graves (Ley Nacional 24.449).


## Rutas, controles y SINAI

En Chaco, las infracciones en rutas, caminos, autopistas y autovías provinciales o nacionales las resuelve la Dirección de Juzgamiento Administrativo e Infracciones de Tránsito del Ministerio de Seguridad. Esas actas pueden no figurar en los juzgados municipales. El organismo emisor figura en el acta; si es de otra jurisdicción adherida al sistema nacional, podés consultarla en SINAI. Referencia: [policiacaminera.chaco.gov.ar](https://policiacaminera.chaco.gov.ar/consultas).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo en Chaco, es fundamental verificar que no tenga multas de tránsito pendientes. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas en situación regular no frenan la transferencia en el Registro
- En la consulta por patente pueden aparecer multas que el vendedor no declaró
- Verificar multas antes de la compra evita sorpresas y gastos no previstos


## Consulta web usada como referencia

- **Ingresá el dominio:** Escribí la patente del vehículo en el buscador de Patente.ar (formato viejo o nuevo: ABC123 o AB123CD).
- **Verificación automática:** Nuestro sistema consulta en tiempo real las infracciones registradas en Dirección Provincial de Tránsito de la Provincia del Chaco.
- **Revisá el resultado:** Vas a ver el detalle de cada acta o boleta: fecha, tipo de infracción, monto y estado de pago.
- **Descargá tu informe:** Podés descargar un informe completo con todas las multas del vehículo en Chaco y otros municipios.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Departamentos y ciudades de la Provincia del Chaco

Esta guía aplica para infracciones de tránsito en toda la Provincia del Chaco

- Resistencia
- Presidencia Roque Sáenz Peña
- Villa Ángela
- Charata
- General San Martín
- Quitilipi
- Castelli
- Las Breñas
- Machagai
- Barranqueras


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas en Lanús por patente](https://patente.ar/multas-en-lanus)
- [Consultar multas en Lomas de Zamora por patente](https://patente.ar/multas-en-lomas-de-zamora)


## Preguntas frecuentes para integradores

### ¿Cómo puedo saber si tengo multas en Chaco?

Podés consultar si tu vehículo tiene multas de tránsito en Chaco ingresando la patente en Patente.ar. Nuestro sistema verifica automáticamente las infracciones registradas en Dirección Provincial de Tránsito y te muestra el detalle de cada acta pendiente.

### ¿Qué necesito para consultar multas en Chaco?

Solo necesitás el número de patente (dominio) del vehículo. Aceptamos tanto el formato de patente vieja (ABC123) como el formato nuevo Mercosur (AB123CD).

### ¿Cómo consultar multas en Chaco por DNI?

Sí, las de rutas. El portal de la Policía Caminera (policiacaminera.chaco.gov.ar/consultas) busca por dominio o por DNI. Las que labra cada ciudad se consultan en su municipio. En Patente.ar la búsqueda es por patente.

## Probar Chaco en Playground

Para validar una consulta de multas en Chaco, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Chaco](https://patente.ar/multas-en-chaco)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
