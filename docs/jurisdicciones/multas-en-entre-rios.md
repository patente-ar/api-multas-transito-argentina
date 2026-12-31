---
title: "API multas en Entre Ríos por patente"
description: "Documentacion para integrar consulta de multas de transito en Entre Ríos por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-entre-rios/
---

# API multas en Entre Ríos por patente

Las multas de rutas de Entre Ríos se consultan en Monitoreo Vial, el portal de la Provincia, con la patente o el número de acta. Las de ciudades como Paraná o Concordia están en el sistema de cada municipio.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-entre-rios`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-entre-rios`.

## Resumen local

Dónde consultar las multas de Entre Ríos: Monitoreo Vial para las de ruta, y Paraná y Concordia aparte. Pago online, 50% en 30 días y descargo en 5.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Entre Ríos |
| Pagina publica | [patente.ar/multas-en-entre-rios](https://patente.ar/multas-en-entre-rios) |
| Slug publico | multas-en-entre-rios |
| Referencia de integracion | infracciones-entre-rios |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Dirección de Prevención y Seguridad Vial de Entre Ríos |
| Host oficial | monitoreovialentrerios.info |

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
Idempotency-Key: multas-en-entre-rios-demo-001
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

- Estado de infracciones por patente
- Detalle normalizado del proveedor
- Trazabilidad por request

La disponibilidad efectiva por API puede depender del contrato, la fuente activa, el estado operativo del organismo y el flujo asincronico configurado para la cuenta.


## Fuente local y canales oficiales

- Organismo o fuente informativa: Dirección de Prevención y Seguridad Vial de Entre Ríos
- Telefono o canal publicado: 0800-199-0006
- Sitio oficial: [monitoreovialentrerios.info](https://monitoreovialentrerios.info/)


## Contexto del organismo

Es parte de la Policía de la Provincia. Labra las actas en rutas nacionales y provinciales, y su director las juzga en todo el territorio que no es ejido municipal (Decreto 863/24). Dentro de cada ciudad juzga la autoridad que fije el municipio.


## Pago online

En Monitoreo Vial cada acta aparece con su vencimiento, el monto y un botón para pagarla. También podés simular un convenio de pago. Con tarjeta se puede pagar hasta en seis cuotas, si el medio lo permite (Decreto 863/24). Las de Paraná se pagan en Mi Paraná.


## Pago presencial

Las multas municipales se pagan donde indique cada municipio. En Concordia, en el Juzgado de Faltas.


## Pago voluntario o descuento

En las actas de ruta, si reconocés la infracción pagás un 50 % menos dentro de los 30 días de constatada la falta (Decreto 863/24, Anexo, art. 2, inc. F, punto 1). En las municipales, el porcentaje y el vencimiento figuran en la notificación.


## Descargo

Para las actas de ruta el descargo se puede hacer online en Monitoreo Vial. Una multa municipal se discute ante el juzgado de esa ciudad.


## Pasos de descargo

- **Tenés 5 días hábiles:** Corren desde la notificación, para presentar el descargo y ofrecer pruebas (Decreto 863/24, Anexo, art. 2, inc. E, puntos 3 y 6). Si no lo hacés a tiempo, perdés ese derecho.
- **Creá un usuario en Monitoreo Vial:** Desde ahí cargás el descargo y la prueba: fotos, documentos o testigos. Si lo rechazan, se pierde el descuento del pago voluntario.
- **Si ya habías vendido el auto:** En el mismo plazo podés oponerte demostrando que lo transferiste antes de la infracción e informando quién lo tiene y su domicilio.
- **Resolución y apelación:** La resolución sale dentro de los 30 días. Contra ella podés apelar en 5 días: el recurso se presenta ante la misma autoridad y lo resuelve la Cámara Contencioso Administrativa.


## Plazos

Las actas de ruta siguen el Decreto 863/24, que reglamenta la Ley provincial 10.025.


## Plazos operativos

- **Plazo para pagar con descuento:** 30 días desde que se constató la falta (Decreto 863/24).
- **Plazo para presentar descargo:** 5 días hábiles desde la notificación (Decreto 863/24). En las municipales, el que indique la notificación.
- **Prescripción de la infracción:** 2 años para faltas leves y 5 años para faltas graves (Ley nacional 24.449, art. 89, por adhesión de la Ley 10.025).
- **Prescripción de la multa firme:** 5 años para la sanción (Ley nacional 24.449, art. 89).


## Rutas, controles y SINAI

Las actas de rutas entrerrianas están en Monitoreo Vial. SINAI sirve para otra cosa: buscar por documento o patente las actas de las jurisdicciones adheridas al sistema nacional, dentro y fuera de Entre Ríos. El organismo que te multó figura en el acta. Referencia nacional: [SINAI](https://consultainfracciones.seguridadvial.gob.ar).


## Controles frecuentes

- Actas de jurisdicciones adheridas al sistema nacional



## Compra venta y riesgo operativo

Las multas en situación regular no frenan la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda no se borra con la venta. Buscá la patente antes de firmar y acordá quién la paga.




## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Departamentos y ciudades de la Provincia de Entre Ríos

Esta guía aplica para infracciones de tránsito en toda la Provincia de Entre Ríos

- Paraná
- Concordia
- Gualeguaychú
- Gualeguay
- Concepción del Uruguay
- Victoria
- La Paz
- Diamante
- Federación
- Villaguay


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Santa Fe por patente](https://patente.ar/multas-en-santa-fe)
- [Consultar multas en Buenos Aires (Provincia) por patente](https://patente.ar/multas-en-buenos-aires)
- [Consultar multas en Corrientes por patente](https://patente.ar/multas-en-corrientes)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas nacionales en SINAI](https://patente.ar/multas-en-sinai)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en Entre Ríos por patente?

En Monitoreo Vial, elegí la búsqueda por dominio y escribí la patente. Ahí están las actas de rutas nacionales y provinciales, con su monto y vencimiento. Las multas de una ciudad no aparecen: hay que buscarlas en ese municipio.

### ¿Cómo consultar multas en Entre Ríos por DNI?

Monitoreo Vial no busca por DNI: pide la patente, o el número de acta con la fecha. Por documento podés buscar en Concordia y en SINAI, la consulta nacional.

### ¿Cómo sé si la multa es de la Policía o de una ciudad?

Mirá el lugar y el organismo en el acta. Si fue en una ruta, es de la Dirección de Prevención y Seguridad Vial; si fue dentro de una ciudad, del municipio. Cada uno cobra y resuelve lo suyo.

## Probar Entre Ríos en Playground

Para validar una consulta de multas en Entre Ríos, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Entre Ríos](https://patente.ar/multas-en-entre-rios)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
