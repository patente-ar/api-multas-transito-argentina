---
title: "API multas en Escobar por patente"
description: "Documentacion para integrar consulta de multas de transito en Escobar por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-escobar/
---

# API multas en Escobar por patente

Qué organismo resuelve las multas de tránsito en Escobar, cómo pagarlas, dónde presentar un descargo, cómo funciona el estacionamiento medido y qué plazos rigen.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-escobar`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-escobar`.

## Resumen local

Cómo consultar y pagar multas de tránsito en Escobar. Secretaría Contravencional, descargo y valor vigente de la Unidad Fija bonaerense.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Escobar |
| Pagina publica | [patente.ar/multas-en-escobar](https://patente.ar/multas-en-escobar) |
| Slug publico | multas-en-escobar |
| Referencia de integracion | infracciones-escobar |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Secretaría Contravencional |
| Host oficial | escobar.gob.ar |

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
Idempotency-Key: multas-en-escobar-demo-001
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

- Organismo o fuente informativa: Secretaría Contravencional
- Direccion publicada: Alberdi 526, Belén de Escobar, Buenos Aires
- Horario publicado: Lunes a viernes de 8:00 a 14:00 hs
- Telefono o canal publicado: (0348) 443-4040
- Sitio oficial: [escobar.gob.ar](https://escobar.gob.ar)


## Contexto del organismo

La Secretaría Contravencional del Municipio de Escobar es el organismo encargado de gestionar las infracciones de tránsito cometidas dentro del partido de Escobar. Allí se pueden realizar descargos, consultar el estado de actas y gestionar el pago de multas de forma presencial. Si preferís evitar la fila, consultá tus multas en Escobar online desde Patente.ar antes de acercarte.


## Pago online

El Municipio de Escobar publica la consulta de infracciones de tránsito por patente en su Secretaría Virtual (contravencional.escobar.gob.ar). Como lugar de pago de las contravenciones indica la Secretaría Contravencional, Alberdi 526, Belén de Escobar.


## Pago presencial

Podés acercarte a la Secretaría Contravencional (Alberdi 526, Belén de Escobar) en el horario de atención de lunes a viernes de 8:00 a 14:00 hs. Se aceptan pagos en efectivo y con tarjeta según disponibilidad.


## Pago voluntario o descuento

El Municipio de Escobar no cuenta con un programa de descuento por pronto pago al momento de esta verificación. Se recomienda consultar en la Secretaría Contravencional (Alberdi 526) si existen condiciones especiales de pago vigentes.


## Descargo

Si considerás que una multa fue mal labrada o tenés argumentos para impugnarla, podés presentar un descargo ante la Secretaría Contravencional del Municipio de Escobar. Antes de ir, consultá tus multas en Escobar desde Patente.ar para tener el detalle de cada acta. El procedimiento general es:


## Pasos de descargo

- **Presentarte dentro del plazo:** Según la reglamentación de la Ley 13.927 (Decreto 532/09, Anexo I, art. 35), tenés 30 días desde la notificación para el pago voluntario y, vencidos, 15 días para presentar el descargo. Revisá el plazo que figura en tu notificación.
- **Reunir la documentación:** Llevá copia del acta de infracción, DNI, licencia de conducir y toda la documentación que respalde tu descargo.
- **Presentar el escrito:** Podés redactar el descargo por escrito explicando los motivos de la impugnación y presentarlo en mesa de entradas de la Secretaría Contravencional.
- **Resolución:** La Secretaría Contravencional evaluará tu descargo y emitirá una resolución. En caso de rechazo, podés apelar ante la instancia correspondiente.


## Plazos

Las multas de tránsito en Escobar se rigen por la Ley provincial 13.927, que adhiere a la Ley nacional 24.449. Según el art. 89 de la Ley 24.449, la acción prescribe a los 2 años si la falta es leve y a los 5 años si es grave, y la sanción prescribe a los 5 años. La prescripción se interrumpe si cometés una falta grave o por la secuela del juicio.


## Plazos operativos

- **Plazo para presentar descargo:** 15 días desde el vencimiento de los 30 días de pago voluntario (Decreto 532/09, Anexo I, art. 35).
- **Prescripción de la infracción:** 2 años para faltas leves y 5 años para faltas graves (Ley nacional 24.449, art. 89).
- **Prescripción de la multa firme:** 5 años (Ley nacional 24.449, art. 89).


## Rutas, controles y SINAI

Las infracciones de tránsito en rutas, caminos, autopistas, autovías o semiautopistas provinciales o nacionales que pasan por el partido de Escobar, aunque crucen el ejido urbano, las juzga la Justicia Administrativa de Infracciones de Tránsito Provincial (Ley 13.927, art. 32). Por eso pueden no figurar entre las multas municipales: consultalas en InfraccionesBA, el sitio de la Provincia. Si la infracción fue en una ruta nacional y tu domicilio está en una jurisdicción adherida al sistema de cooperación interprovincial, podés pedir que la juzgue el juez de tu domicilio. Referencia: [infraccionesba.gba.gob.ar](https://infraccionesba.gba.gob.ar).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo en Escobar, es fundamental verificar que no tenga multas de tránsito pendientes. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar. Antes de cerrar la operación, consultá el estado del vehículo.


## Puntos a revisar antes de operar

- Las multas en situación regular no frenan la transferencia en el Registro
- En la consulta por patente pueden aparecer multas que el vendedor no declaró
- Verificar multas antes de la compra evita sorpresas y gastos no previstos


## Consulta web usada como referencia

- **Ingresá el dominio:** Escribí la patente del vehículo en el buscador de Patente.ar (formato viejo o nuevo: ABC123 o AB123CD).
- **Verificación automática:** Nuestro sistema consulta en tiempo real las infracciones registradas en la Secretaría Contravencional del Municipio de Escobar.
- **Revisá el resultado:** Vas a ver el detalle de cada acta o boleta: fecha, tipo de infracción, monto y estado de pago.
- **Descargá tu informe:** Podés descargar un informe completo con todas las multas del vehículo en Escobar y otros municipios.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Localidades relacionadas

- Belén de Escobar
- Garín
- Ingeniero Maschwitz
- Loma Verde
- Matheu
- Maquinista Savio


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en Buenos Aires (Provincia) por patente](https://patente.ar/multas-en-buenos-aires)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas en Hurlingham por patente](https://patente.ar/multas-en-hurlingham)


## Preguntas frecuentes para integradores

### ¿Cómo puedo saber si tengo multas en Escobar?

Podés consultar si tu vehículo tiene multas de tránsito en Escobar ingresando la patente en Patente.ar. Nuestro sistema verifica automáticamente las infracciones registradas en la Secretaría Contravencional del Municipio de Escobar y te muestra el detalle de cada acta pendiente.

### ¿Qué necesito para consultar multas en Escobar?

Solo necesitás el número de patente (dominio) del vehículo. Aceptamos tanto el formato de patente vieja (ABC123) como el formato nuevo Mercosur (AB123CD).

### ¿Cómo consultar multas en Escobar por DNI?

Sí. El portal de la Secretaría Contravencional (contravencional.escobar.gob.ar) busca por patente o por número de documento. Las actas de rutas y autopistas se buscan en InfraccionesBA (infraccionesba.gba.gob.ar), también por dominio o documento. En Patente.ar la búsqueda es por patente.

## Probar Escobar en Playground

Para validar una consulta de multas en Escobar, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Escobar](https://patente.ar/multas-en-escobar)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
