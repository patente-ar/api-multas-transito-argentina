---
title: "API multas en Avellaneda por patente"
description: "Documentacion para integrar consulta de multas de transito en Avellaneda por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-avellaneda/
---

# API multas en Avellaneda por patente

Qué organismo resuelve las multas de tránsito en Avellaneda, cómo pagarlas, dónde presentar un descargo y qué plazos rigen.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-avellaneda`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-avellaneda`.

## Resumen local

Cómo consultar y pagar multas de tránsito en Avellaneda. Juzgados de Faltas, descargos y consulta oficial en multas.mda.gob.ar.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Avellaneda |
| Pagina publica | [patente.ar/multas-en-avellaneda](https://patente.ar/multas-en-avellaneda) |
| Slug publico | multas-en-avellaneda |
| Referencia de integracion | infracciones-avellaneda |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Juzgados de Faltas Municipales de Avellaneda |
| Host oficial | mda.gob.ar |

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
Idempotency-Key: multas-en-avellaneda-demo-001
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

- Organismo o fuente informativa: Juzgados de Faltas Municipales de Avellaneda
- Direccion publicada: Cnel. Brandsen 2270, Sarandí (Juzgados N.º 1 a 4)
- Horario publicado: Lunes a viernes de 9:00 a 13:30 hs
- Telefono o canal publicado: (011) 4468-6424 / 4468-6423 (Juzgado N.º 1), 4468-6386 (N.º 2), 4468-6385 (N.º 3) y 4468-6382 (N.º 4)
- Sitio oficial: [mda.gob.ar](https://www.mda.gob.ar)


## Contexto del organismo

Los Juzgados de Faltas del Municipio de Avellaneda son los organismos encargados de gestionar las infracciones de tránsito cometidas dentro del partido. El Juzgado N°1 está en la sede municipal y los Juzgados N°2, 3 y 4 funcionan en Brandsen 2270 (Sarandí). Allí se pueden realizar descargos, consultar el estado de actas y gestionar el pago de multas. Si preferís evitar la fila, consultá tus multas en Avellaneda online desde Patente.ar antes de acercarte. Dirección y teléfonos verificados el 25/11/2026 en mda.gob.ar.


## Pago online

La Municipalidad de Avellaneda publica una consulta de multas de tránsito en multas.mda.gob.ar, por dominio, DNI o CUIT. Si tu acta no muestra un medio de pago en línea, el pago se autoriza en el Juzgado de Faltas y se hace en las cajas de la Tesorería Municipal, en la planta baja del Hall Central del Edificio Municipal.


## Pago presencial

El pago de la multa se autoriza en el Juzgado y se efectiviza en las cajas habilitadas por la Tesorería Municipal en la planta baja del Hall Central del Edificio Municipal.


## Pago voluntario o descuento

Si reconocés la infracción y la pagás de forma voluntaria, la multa se reduce un 50% sobre el monto mínimo previsto para esa falta. Rige para las faltas a las normas de circulación en la vía pública (Ley nacional 24.449, art. 85, a la que adhiere la Ley provincial 13.927, y Decreto 532/09, Anexo III, art. 40). Si tu acta admite el pago voluntario, la notificación tiene que informártelo junto con los medios de pago (Ley 13.927, art. 35); el plazo figura ahí.


## Descargo

Si considerás que una multa fue mal labrada o tenés argumentos para impugnarla, podés presentar un descargo ante Juzgados de Faltas Municipales. Antes de ir, consultá tus multas en Avellaneda desde Patente.ar para tener el detalle de cada acta. El procedimiento general es:


## Pasos de descargo

- **Presentarte dentro del plazo:** Según la reglamentación de la Ley 13.927 (Decreto 532/09, Anexo I, art. 35), tenés 30 días desde la notificación para el pago voluntario y, vencidos, 15 días para presentar el descargo. Revisá el plazo que figura en tu notificación.
- **Reunir la documentación:** Llevá copia del acta de infracción, DNI, licencia de conducir y toda la documentación que respalde tu descargo.
- **Presentar el escrito:** Podés redactar el descargo por escrito explicando los motivos y presentarlo en mesa de entradas de Juzgados de Faltas Municipales.
- **Resolución:** Juzgados de Faltas Municipales evaluará tu descargo y emitirá una resolución. En caso de rechazo, podés apelar ante la instancia correspondiente.


## Plazos

Las multas de tránsito en Avellaneda siguen los plazos establecidos por la normativa provincial (Ley 13.927 de la Provincia de Buenos Aires) y la ordenanza municipal vigente.


## Plazos operativos

- **Plazo para presentar descargo:** 15 días desde el vencimiento de los 30 días de pago voluntario (Decreto 532/09, Anexo I, art. 35).
- **Prescripción de la infracción:** 2 años para faltas leves y 5 años para faltas graves (Ley nacional 24.449, art. 89).
- **Prescripción de la multa firme:** 5 años para la sanción, sea la falta leve o grave (Ley nacional 24.449, art. 89).


## Rutas, controles y SINAI

Las infracciones de tránsito en rutas, caminos, autopistas, autovías o semiautopistas provinciales o nacionales que pasan por el partido de Avellaneda, aunque crucen el ejido urbano, las juzga la Justicia Administrativa de Infracciones de Tránsito Provincial (Ley 13.927, art. 32). Por eso pueden no figurar entre las multas municipales: consultalas en InfraccionesBA, el sitio de la Provincia. Si la infracción fue en una ruta nacional y tu domicilio está en una jurisdicción adherida al sistema de cooperación interprovincial, podés pedir que la juzgue el juez de tu domicilio. Referencia: [infraccionesba.gba.gob.ar](https://infraccionesba.gba.gob.ar).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo en Avellaneda, es fundamental verificar que no tenga multas de tránsito pendientes. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas en situación regular no frenan la transferencia en el Registro
- En la consulta por patente pueden aparecer multas que el vendedor no declaró
- Verificar multas antes de la compra evita sorpresas y gastos no previstos


## Consulta web usada como referencia

- **Ingresá el dominio:** Escribí la patente del vehículo en el buscador de Patente.ar (formato viejo o nuevo: ABC123 o AB123CD).
- **Verificación automática:** Nuestro sistema consulta en tiempo real las infracciones registradas en Juzgados de Faltas Municipales de Avellaneda, Buenos Aires.
- **Revisá el resultado:** Vas a ver el detalle de cada acta o boleta: fecha, tipo de infracción, monto y estado de pago.
- **Descargá tu informe:** Podés descargar un informe completo con todas las multas del vehículo en Avellaneda y otros municipios.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Localidades relacionadas

- Avellaneda
- Sarandí
- Wilde
- Dock Sud
- Villa Domínico
- Piñeiro
- Crucecita
- Gerli


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas en Lanús por patente](https://patente.ar/multas-en-lanus)
- [Consultar multas en Lomas de Zamora por patente](https://patente.ar/multas-en-lomas-de-zamora)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en Avellaneda por patente?

Podés consultar multas e infracciones en Avellaneda ingresando la patente en Patente.ar. Nuestro sistema verifica automáticamente las actas registradas en Juzgados de Faltas Municipales y te muestra el detalle de cada infracción pendiente.

### ¿Qué necesito para consultar multas en Avellaneda?

Solo necesitás el número de patente (dominio) del vehículo. Aceptamos tanto el formato de patente vieja (ABC123) como el formato nuevo Mercosur (AB123CD).

### ¿Cómo consultar multas en Avellaneda por DNI?

Sí. El buscador de la Municipalidad de Avellaneda (multas.mda.gob.ar) acepta dominio, DNI o CUIT. Las actas de rutas y autopistas se buscan en InfraccionesBA (infraccionesba.gba.gob.ar), también por dominio o documento. En Patente.ar la búsqueda es por patente.

## Probar Avellaneda en Playground

Para validar una consulta de multas en Avellaneda, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Avellaneda](https://patente.ar/multas-en-avellaneda)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
