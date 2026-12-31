---
title: "API multas en La Plata por patente"
description: "Documentacion para integrar consulta de multas de transito en La Plata por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-la-plata/
---

# API multas en La Plata por patente

Las multas municipales de La Plata se consultan online en el portal del Juzgado de Faltas, con la patente o el documento. Las de rutas y autopistas están en InfraccionesBA, el sitio de la Provincia.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-la-plata`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-la-plata`.

## Resumen local

Dónde consultar las multas de La Plata por patente o DNI, cómo pagarlas con tarjeta, pedir una prórroga, sacar el libre deuda y hacer el descargo online.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | La Plata |
| Pagina publica | [patente.ar/multas-en-la-plata](https://patente.ar/multas-en-la-plata) |
| Slug publico | multas-en-la-plata |
| Referencia de integracion | infracciones-la-plata |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Juzgados de Faltas N.º 4 y 5 de La Plata |
| Host oficial | faltas.laplata.gob.ar |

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
Idempotency-Key: multas-en-la-plata-demo-001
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

- Organismo o fuente informativa: Juzgados de Faltas N.º 4 y 5 de La Plata
- Direccion publicada: Calle 48 N.º 786, La Plata
- Horario publicado: De 8:00 a 15:00 según InfraccionesBA; el portal municipal indica hasta las 14:00. Conviene sacar turno en turnos.laplata.gob.ar.
- Telefono o canal publicado: 0221 412-4200
- Sitio oficial: [faltas.laplata.gob.ar](https://faltas.laplata.gob.ar/es-ar/)


## Contexto del organismo

Los dos juzgados municipales que resuelven multas de tránsito comparten sede en calle 48. Las infracciones de rutas y autopistas van al Juzgado Provincial La Plata: Av. 7 N.º 540, entre 42 y 43, de 8:00 a 14:00, WhatsApp 221 303-6538. Datos verificados el 31/12/2026 en InfraccionesBA.


## Pago online

Las municipales se pagan con tarjeta en el portal de actas de La Plata, con una cuenta de Autogestión, que también guarda los comprobantes. Las provinciales, en InfraccionesBA, con débito, crédito, Debin o home banking (Red Link o Pago Mis Cuentas).


## Pago presencial

Para una multa municipal, pedí turno en el Juzgado de Faltas (calle 48 N.º 786). Las provinciales se pagan con el cupón de InfraccionesBA en Banco Provincia, Provincia Net, Rapipago, Pago Fácil o cajeros de la red Link.


## Pago voluntario o descuento

Si reconocés la infracción, pagás la mitad del monto mínimo de esa falta (Ley nacional 24.449, art. 85, y Decreto 532/09, Anexo III, art. 40). La fecha límite figura en la notificación. En las actas municipales, el titular del vehículo puede pedir una prórroga online por única vez.


## Descargo

En La Plata el descargo municipal se puede hacer online. Si el acta es de una ruta o autopista, va al Juzgado Provincial.


## Pasos de descargo

- **Fijate de quién es el acta:** El juzgado que interviene figura en la notificación. Municipal: calle 48. Provincial: Av. 7.
- **Si es municipal:** Entrá al portal de actas con una cuenta de Autogestión y cargá el descargo. Tenés que ser el titular del vehículo. También podés ir con turno.
- **Si es provincial:** En persona o por escrito ante el juez, o en juzgadolaplata@transporte.gba.gob.ar. Si vivís a más de 60 km, podés mandarlo por correo postal.
- **Qué juntar:** Número de acta, DNI, licencia, cédula o título del vehículo y la prueba. Si ya habías vendido el auto, la denuncia de venta.


## Plazos

En La Plata rigen la Ley 13.927 de la Provincia y la Ley nacional 24.449.


## Plazos operativos

- **Plazo para notificarte:** 60 días hábiles desde la infracción para despachar la notificación (Ley 13.927, art. 35, inc. g).
- **Plazo para presentar descargo:** 15 días desde que vencen los 30 días de pago voluntario (Decreto 532/09, Anexo I, art. 35).
- **Prescripción de la infracción:** 2 años para faltas leves y 5 años para faltas graves (Ley nacional 24.449, art. 89).
- **Prescripción de la multa firme:** 5 años para la sanción, sea la falta leve o grave (Ley nacional 24.449, art. 89).


## Rutas, controles y SINAI

Si la infracción fue en una ruta, un camino o una autopista, la juzga la Provincia aunque la vía cruce la ciudad (Ley 13.927, art. 32). No se resuelve en calle 48 ni aparece en la consulta municipal: buscala en InfraccionesBA. Una misma patente puede tener actas en los dos sistemas. Referencia: [infraccionesba.gba.gob.ar](https://infraccionesba.gba.gob.ar).


## Controles frecuentes

- Fotomultas en rutas y autopistas
- Exceso de velocidad
- Controles provinciales



## Compra venta y riesgo operativo

Las multas en situación regular no frenan la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda no se borra con la venta. Buscá la patente antes de firmar y acordá quién la paga.




## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Buenos Aires (Provincia) por patente](https://patente.ar/multas-en-buenos-aires)
- [Consultar multas en Berisso por patente](https://patente.ar/multas-en-berisso)
- [Consultar multas en Quilmes por patente](https://patente.ar/multas-en-quilmes)
- [Consultar multas en Mar del Plata por patente](https://patente.ar/multas-en-mar-del-plata)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en La Plata por patente?

Entrá al portal de actas de La Plata, elegí «Patente» y escribí el dominio. Vas a ver las actas vencidas y las que todavía no vencieron. El portal avisa que puede haber actas en proceso que aún no figuran. Para las de rutas, repetí la búsqueda en InfraccionesBA.

### ¿Cómo consultar multas en La Plata por DNI?

Los dos portales municipales buscan por documento además de por patente. InfraccionesBA, también.

### ¿Cómo saco el libre deuda del Juzgado de Faltas de La Plata?

Desde faltas.laplata.gob.ar: buscá el vehículo por patente o a la persona por documento y pedí el libre deuda ahí mismo. No incluye las multas provinciales.

## Probar La Plata en Playground

Para validar una consulta de multas en La Plata, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en La Plata](https://patente.ar/multas-en-la-plata)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
