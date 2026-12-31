---
title: "API multas en Mar del Plata por patente"
description: "Documentacion para integrar consulta de multas de transito en Mar del Plata por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-mar-del-plata/
---

# API multas en Mar del Plata por patente

Las multas municipales de Mar del Plata se consultan por patente en mardelplata.gob.ar/infracciones y se descargan con el 50 % de descuento ya aplicado. Las de las rutas 2, 11 y 88 están en InfraccionesBA.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-mar-del-plata`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-mar-del-plata`.

## Resumen local

Dónde consultar las multas de Mar del Plata por patente: las municipales se descargan con 50% de descuento y las de las rutas 2, 11 y 88 son de la Provincia.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Mar del Plata |
| Pagina publica | [patente.ar/multas-en-mar-del-plata](https://patente.ar/multas-en-mar-del-plata) |
| Slug publico | multas-en-mar-del-plata |
| Referencia de integracion | infracciones-mar-del-plata |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Tribunal Municipal de Faltas y Juzgado Administrativo Provincial |
| Host oficial | mardelplata.gob.ar/infracciones |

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
Idempotency-Key: multas-en-mar-del-plata-demo-001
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

- Organismo o fuente informativa: Tribunal Municipal de Faltas y Juzgado Administrativo Provincial
- Direccion publicada: Garay 3136 (Tribunal Municipal de Faltas). Av. Independencia 2846, primer piso (Juzgado Provincial)
- Horario publicado: Tribunal Municipal: de 8:15 u 8:30 a 13:30, según el juzgado. Juzgado Provincial: de 8:00 a 14:00.
- Telefono o canal publicado: (0223) 499-7960 (Tribunal Municipal de Faltas)
- Sitio oficial: [mardelplata.gob.ar/infracciones](https://www.mardelplata.gob.ar/infracciones)


## Contexto del organismo

Los juzgados municipales funcionan en Garay 3136 y juzgan lo que pasa en las calles del partido de General Pueyrredon. Las infracciones de rutas las juzga la Provincia, que tiene un juzgado propio en Mar del Plata: Av. Independencia 2846, primer piso, WhatsApp 223 589-1108 y 223 589-1442. Datos verificados el 31/12/2026 en InfraccionesBA.


## Pago online

Las municipales se pagan con Mercado Pago, sin ir al juzgado. Las provinciales, en InfraccionesBA, con débito, crédito, Debin o home banking (Red Link o Pago Mis Cuentas). Las faltas graves municipales no entran: hay que presentarse en el juzgado.


## Pago presencial

Las municipales, con la multa descargada, en Pago Fácil, Rapipago o las cajas de la Tesorería (Palacio Municipal, entrada por Rioja, de lunes a viernes de 8:30 a 13:00). Las provinciales, con el cupón de InfraccionesBA, en Banco Provincia, Provincia Net, Rapipago, Pago Fácil o cajeros de la red Link.


## Pago voluntario o descuento

La multa municipal se descarga con el 50 % ya descontado, y el beneficio vale hasta el momento de la audiencia en el juzgado. En las provinciales pagás la mitad del valor mínimo hasta el vencimiento impreso en la notificación. Si renunciás al pago voluntario para hacer un descargo, perdés el descuento.


## Descargo

En el Municipio, el descargo se puede mandar por correo electrónico. En la Provincia, va al Juzgado Provincial de Av. Independencia.


## Pasos de descargo

- **Si la multa es municipal:** Presentalo por escrito, por correo electrónico, ante el juez que figura en la citación, o en la audiencia. Los vehículos secuestrados se tramitan en persona en Garay 3136.
- **Si la multa es de una ruta:** Tenés 15 días desde que vence el pago voluntario (Decreto 532/09, Anexo I, art. 35). Podés ir en persona, escribir a juzgadomdp3@transporte.gba.gob.ar o mandarlo por correo postal si vivís a más de 60 km.
- **Revisá si la fotomulta es válida:** El equipo tiene que estar homologado y autorizado. Si controla una velocidad menor a la máxima legal, tiene que haber un cartel al menos 500 metros antes; sin esa señal la multa es nula (Ley 13.927, arts. 28 y 28 bis).
- **Respetá la fecha de la audiencia:** Si no vas, el juez dicta sentencia con lo que hay en el expediente.


## Plazos

En Mar del Plata rigen la Ley 13.927 de la Provincia y la Ley nacional 24.449.


## Plazos operativos

- **Plazo para notificarte:** 60 días hábiles desde la infracción: una multa de enero puede llegar recién en abril (Ley 13.927, art. 35, inc. g).
- **Plazo para presentar descargo:** En las municipales, hasta la audiencia. En las provinciales, 15 días desde que vence el pago voluntario (Decreto 532/09, Anexo I, art. 35).
- **Prescripción de la infracción:** 2 años para faltas leves y 5 años para faltas graves (Ley nacional 24.449, art. 89).
- **Prescripción de la multa firme:** 5 años para la sanción, sea la falta leve o grave (Ley nacional 24.449, art. 89).


## Rutas, controles y SINAI

Las infracciones en las rutas 2, 11 y 88 las juzga la Provincia aunque la vía cruce la ciudad y el control sea municipal (Ley 13.927, art. 32). No aparecen en la consulta de Mar del Plata: buscalas en InfraccionesBA. Si vivís en otra provincia y la ruta es nacional, podés pedir que juzgue el juez de tu domicilio, si tu jurisdicción está adherida al sistema de cooperación. Referencia: [infraccionesba.gba.gob.ar](https://infraccionesba.gba.gob.ar).


## Controles frecuentes

- Controles de velocidad en las rutas 2, 11 y 88
- Semáforos en la ruta 11
- Controles provinciales



## Compra venta y riesgo operativo

Las multas en situación regular no frenan la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda no se borra con la venta. Buscá la patente antes de firmar y acordá quién la paga.




## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Barrios y zonas de Mar del Plata

Esta guía aplica para infracciones de tránsito en toda la ciudad

- Centro
- Punta Mogotes
- La Perla
- Playa Grande
- Los Troncos
- Constitución
- Sierra de los Padres
- Batán


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Buenos Aires (Provincia) por patente](https://patente.ar/multas-en-buenos-aires)
- [Consultar multas en Necochea por patente](https://patente.ar/multas-en-necochea)
- [Consultar multas en La Plata por patente](https://patente.ar/multas-en-la-plata)
- [Consultar multas en Bahía Blanca por patente](https://patente.ar/multas-en-bahia-blanca)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas municipales en Mar del Plata por patente?

Entrá a mardelplata.gob.ar/infracciones, el sistema del Municipio de General Pueyrredon, y buscá la patente. Ahí ves las multas, las descargás y las pagás. Para las de ruta, repetí la búsqueda en InfraccionesBA.

### ¿Cómo consultar multas en Mar del Plata por DNI?

InfraccionesBA busca por documento las actas de rutas y autovías. Las municipales se consultan en mardelplata.gob.ar/infracciones. En Patente.ar la búsqueda es por patente.

### ¿Dónde están las fotomultas de Mar del Plata?

El Municipio publica 16 cruces con control de semáforo en rojo, como Colón y Jara o Luro y Tres Arroyos, y 15 puntos de velocidad en la ciudad, tres de ellos sobre la costa (Av. P. P. Ramos). En ruta hay equipos fijos en la 88, km 5,5 y 12,3, y móviles en la 2, la 11 y la 88. Listado de diciembre de 2026.

## Probar Mar del Plata en Playground

Para validar una consulta de multas en Mar del Plata, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Mar del Plata](https://patente.ar/multas-en-mar-del-plata)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
