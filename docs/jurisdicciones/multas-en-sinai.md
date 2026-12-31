---
title: "API multas en SINAI por patente"
description: "Documentacion para integrar consulta de multas de transito en SINAI por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-sinai/
---

# API multas en SINAI por patente

Consultá multas informadas por SINAI y revisá la jurisdicción real que devuelve cada acta adherida.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-sinai`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-sinai`.

## Resumen local

Qué es el SINAI y cómo consultar por patente en el sitio de la ANSV las actas de las jurisdicciones adheridas: pago, descargo y organismo emisor.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | SINAI |
| Pagina publica | [patente.ar/multas-en-sinai](https://patente.ar/multas-en-sinai) |
| Slug publico | multas-en-sinai |
| Referencia de integracion | infracciones-sinai |
| Ultima actualizacion | 2026-11-24 |
| Organismo o fuente | Sistema Nacional de Administración de Infracciones (SINAI) |
| Host oficial | consultainfracciones.seguridadvial.gob.ar |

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
Idempotency-Key: multas-en-sinai-demo-001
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

- Consulta de infracciones por dominio del vehículo
- Jurisdicción devuelta por el CSV de SINAI
- Número de acta, fecha, motivo y estado cuando la fuente los informa
- Monto y pago voluntario cuando están disponibles
- Juzgado u organismo emisor informado por la jurisdicción adherida

La disponibilidad efectiva por API puede depender del contrato, la fuente activa, el estado operativo del organismo y el flujo asincronico configurado para la cuenta.


## Fuente local y canales oficiales

- Organismo o fuente informativa: Sistema Nacional de Administración de Infracciones (SINAI)
- Direccion publicada: La gestión depende de la jurisdicción adherida que figure en el acta.
- Sitio oficial: [consultainfracciones.seguridadvial.gob.ar](https://consultainfracciones.seguridadvial.gob.ar)


## Contexto del organismo

SINAI es el sistema administrado por la Agencia Nacional de Seguridad Vial para consultar infracciones cargadas por jurisdicciones adheridas. La carga, exactitud, juzgamiento, pago y actualización de cada acta dependen de la jurisdicción que la emitió.


## Pago online

Si la jurisdicción adherida ofrece pago online, usá únicamente el enlace oficial que figure en la liquidación, en SINAI o en el organismo emisor.


## Pago presencial

El pago presencial no depende de SINAI como cobertura genérica, sino de la jurisdicción que emitió el acta. Revisá el organismo, juzgado o liquidación oficial que figure en la infracción.


## Pago voluntario o descuento

El pago voluntario o descuento por pronto pago depende de la normativa y plazos de la jurisdicción que emitió el acta.


## Descargo

Si considerás que una infracción informada por SINAI fue mal labrada, el descargo debe presentarse ante la jurisdicción emisora. Patente.ar conserva la jurisdicción que devuelve el CSV para que puedas identificar dónde gestionar cada acta.


## Pasos de descargo

- **Identificá la jurisdicción:** Revisá el campo de jurisdicción, juzgado u organismo emisor que aparece en el detalle de la infracción.
- **Reuní documentación:** Tené a mano DNI, licencia, cédula del vehículo, número de acta y pruebas que respalden tu descargo.
- **Presentá el descargo:** Usá el canal oficial de la jurisdicción que emitió la infracción, no un canal genérico si el acta indica otro organismo.
- **Guardá constancia:** Conservá comprobantes de pago, descargo o resolución administrativa para futuras consultas.


## Plazos

Los plazos de pago voluntario, descargo y prescripción dependen de la jurisdicción adherida que cargó el acta en SINAI.


## Plazos operativos

- **Pago voluntario:** Usá la fecha y descuento que figuren en la liquidación oficial de la jurisdicción emisora.
- **Descargo:** El plazo corre desde la notificación o desde la fecha indicada por el organismo que emitió el acta.
- **Prescripción:** La prescripción depende del tipo de falta y de la normativa nacional, provincial o municipal aplicable.


## Rutas, controles y SINAI

El portal oficial de consulta de infracciones SINAI permite consultar actas de jurisdicciones adheridas al sistema nacional. Argentina.gob.ar describe a SINAI como una herramienta que administra y gestiona de forma centralizada infracciones de tránsito, con carga y juzgamiento a cargo de cada municipio o jurisdicción. Referencia nacional: [SINAI](https://consultainfracciones.seguridadvial.gob.ar).


## Controles frecuentes

- Jurisdicciones adheridas al SINAI
- Controles en rutas nacionales o provinciales
- Actas cargadas por municipios adheridos



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo, consultar SINAI ayuda a detectar actas cargadas por jurisdicciones adheridas que pueden no aparecer en una consulta municipal aislada.


## Puntos a revisar antes de operar

- SINAI consolida infracciones cargadas por jurisdicciones adheridas
- Cada acta conserva su jurisdicción emisora real
- Consultar antes de transferir evita deudas o gestiones inesperadas


## Consulta web usada como referencia

- **Ingresá el dominio:** Escribí la patente del vehículo en Patente.ar con formato viejo o Mercosur.
- **Consulta SINAI:** Patente.ar envía la consulta a la cobertura SINAI del proveedor, identificada internamente como seguridadvial.
- **Revisá cada jurisdicción:** Cuando el CSV devuelve actas, mostramos la jurisdicción informada por la fuente, por ejemplo La Quiaca, Humahuaca o San Fernando.
- **Usá el canal oficial:** Para pagar, liquidar o presentar descargo, seguí el organismo o juzgado que figure en el acta.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Jurisdicciones adheridas al SINAI

La cobertura puede devolver distintas jurisdicciones del país según lo informado por la fuente.

- Municipios adheridos al SINAI
- Jurisdicciones provinciales adheridas
- Controles de rutas nacionales o provinciales
- Actas informadas por organismos emisores
- Juzgados de faltas adheridos


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas en Buenos Aires por patente](https://patente.ar/multas-en-buenos-aires)
- [Consultar multas en Córdoba por patente](https://patente.ar/multas-en-cordoba)
- [Consultar multas en Santa Fe por patente](https://patente.ar/multas-en-santa-fe)
- [Consultar multas en Salta por patente](https://patente.ar/multas-en-salta)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas SINAI por patente?

Ingresá el dominio en Patente.ar. La consulta usa la cobertura SINAI del proveedor y muestra las actas disponibles junto con la jurisdicción devuelta por la fuente.

### ¿Por qué una multa SINAI aparece con otra jurisdicción?

Porque SINAI consolida infracciones de jurisdicciones adheridas. En el detalle mostramos la jurisdicción real informada por el CSV, no solo el nombre de la cobertura SINAI.

### ¿SINAI es una provincia o municipio?

No. SINAI es el Sistema Nacional de Administración de Infracciones. La infracción corresponde a la jurisdicción adherida que cargó el acta.

## Probar SINAI en Playground

Para validar una consulta de multas en SINAI, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en SINAI](https://patente.ar/multas-en-sinai)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
