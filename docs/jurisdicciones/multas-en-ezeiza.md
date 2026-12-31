---
title: "API multas en Ezeiza por patente"
description: "Documentacion para integrar consulta de multas de transito en Ezeiza por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-ezeiza/
---

# API multas en Ezeiza por patente

Las fotomultas y actas de las calles de Ezeiza se consultan en el sistema del municipio con la patente o el documento, sin crear un usuario. Las de la Riccheri y otras autopistas están en InfraccionesBA.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-ezeiza`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-ezeiza`.

## Resumen local

Dónde consultar multas y fotomultas de Ezeiza por patente o DNI, cuáles son de la Provincia, cómo pagarlas con 50% de descuento y cómo hacer el descargo.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Ezeiza |
| Pagina publica | [patente.ar/multas-en-ezeiza](https://patente.ar/multas-en-ezeiza) |
| Slug publico | multas-en-ezeiza |
| Referencia de integracion | infracciones-ezeiza |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Juzgado de Faltas N.º 2 de Ezeiza |
| Host oficial | ezeiza.gob.ar/juzgados.php |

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
Idempotency-Key: multas-en-ezeiza-demo-001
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

- Organismo o fuente informativa: Juzgado de Faltas N.º 2 de Ezeiza
- Direccion publicada: Avellaneda 27, edificio Amigo Néstor, Ezeiza
- Telefono o canal publicado: (11) 6196-9352 y (11) 2309-4486
- Sitio oficial: [ezeiza.gob.ar/juzgados.php](https://www.ezeiza.gob.ar/juzgados.php)


## Contexto del organismo

Juzga las infracciones de las calles del partido. Ahí podés pagar una multa municipal y pedir una audiencia con el juez para hacer el descargo. También atiende por correo en tfaltas2@ezeiza.gob.ar. Datos verificados el 31/12/2026 en ezeiza.gob.ar.


## Pago online

Las municipales se pagan desde la misma consulta del municipio, que cobra con ePagos. Antes de pagar, la pantalla muestra el total, el descuento si todavía corre y el vencimiento de cada acta. Las de autopistas se pagan en InfraccionesBA, con débito, crédito, Debin o home banking (Red Link o Pago Mis Cuentas).


## Pago presencial

Las municipales, en el Juzgado de Faltas N.º 2 (Avellaneda 27). Las de autopistas, con el cupón de InfraccionesBA, en Banco Provincia, Provincia Net, Rapipago, Pago Fácil o cajeros de la red Link.


## Pago voluntario o descuento

Si reconocés la infracción, pagás la mitad del monto mínimo de esa falta (Ley nacional 24.449, art. 85, y Decreto 532/09, Anexo III, art. 40). En las provinciales tenés 30 días desde la notificación; en las municipales, la fecha figura en la notificación y en la consulta.


## Descargo

Primero fijate de quién es el acta: una municipal se discute en Ezeiza y una de autopista, ante la Provincia.


## Pasos de descargo

- **Si el acta es municipal:** Pedí una audiencia con el juez en el Juzgado de Faltas N.º 2, en persona, por teléfono o por correo.
- **Si el acta es de una autopista:** Tenés 15 días desde que vence el pago voluntario (Decreto 532/09, Anexo I, art. 35). InfraccionesBA tiene un formulario para presentar en el juzgado y también un descargo web.
- **Qué llevar:** Copia del acta, DNI, licencia y pruebas: fotos del lugar si el cartel no se veía o la patente está mal leída, o la denuncia de venta si ya habías vendido el auto.
- **Si vivís lejos:** A más de 60 km del lugar de la infracción podés defenderte por escrito y mandarlo por correo postal (Ley 13.927, art. 35, inc. g).


## Plazos

En Ezeiza rigen la Ley 13.927 de la Provincia y la Ley nacional 24.449.


## Plazos operativos

- **Plazo para notificarte:** 60 días hábiles desde la infracción para despachar la notificación (Ley 13.927, art. 35, inc. g).
- **Plazo para presentar descargo:** 15 días desde que vencen los 30 días de pago voluntario (Decreto 532/09, Anexo I, art. 35).
- **Prescripción de la infracción:** 2 años para faltas leves y 5 años para faltas graves (Ley nacional 24.449, art. 89).
- **Prescripción de la multa firme:** 5 años para la sanción, sea la falta leve o grave (Ley nacional 24.449, art. 89).


## Rutas, controles y SINAI

La Riccheri, la Newbery y la Ezeiza–Cañuelas son autopistas: sus infracciones las juzga la Provincia aunque el acta diga Ezeiza (Ley 13.927, art. 32). Se consultan y se pagan en InfraccionesBA. Si venías de otra provincia por una ruta nacional, podés pedir que juzgue el juez de tu domicilio, siempre que esa provincia esté adherida al sistema de cooperación. Referencia: [infraccionesba.gba.gob.ar](https://infraccionesba.gba.gob.ar).


## Controles frecuentes

- Fotomultas en autopistas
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

## Localidades relacionadas

- Ezeiza
- Tristán Suárez
- Canning
- La Unión
- Carlos Spegazzini


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Cañuelas por patente](https://patente.ar/multas-en-canuelas)
- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Lomas de Zamora por patente](https://patente.ar/multas-en-lomas-de-zamora)
- [Consultar multas en La Matanza por patente](https://patente.ar/multas-en-la-matanza)
- [Consultar multas en Buenos Aires (Provincia) por patente](https://patente.ar/multas-en-buenos-aires)


## Preguntas frecuentes para integradores

### ¿Cómo consultar fotomultas en Ezeiza por patente?

Entrá a «Fotomultas» en ezeiza.gob.ar, elegí «Por Dominio» y escribí la patente. No hace falta crear un usuario. El sistema avisa que puede haber actas todavía sin cargar: si no aparece nada, repetí la búsqueda en unas semanas.

### ¿Cómo consultar multas en Ezeiza por DNI?

En la misma consulta, con la opción «Por Documento». El municipio avisa que por patente y por DNI los resultados pueden no coincidir, así que conviene hacer las dos búsquedas. InfraccionesBA también busca por documento.

### ¿Una multa en la autopista Riccheri es de Ezeiza?

No. Las autopistas las juzga la Provincia, aunque la foto se haya sacado dentro del partido. Buscala en InfraccionesBA; en la consulta municipal no va a aparecer.

## Probar Ezeiza en Playground

Para validar una consulta de multas en Ezeiza, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Ezeiza](https://patente.ar/multas-en-ezeiza)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
