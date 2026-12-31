---
title: "API multas en Salta por patente"
description: "Documentacion para integrar consulta de multas de transito en Salta por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-salta/
---

# API multas en Salta por patente

Las multas de la ciudad de Salta se consultan por patente en el portal de Rentas de la Municipalidad. Las de la Policía y de otras localidades salteñas se buscan en SINAI, la consulta nacional.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-salta`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-salta`.

## Resumen local

Dónde consultar las multas de Salta por patente en el portal de Rentas Municipal, cómo pagarlas con 50% de descuento y hacer el descargo en el Tribunal.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Salta |
| Pagina publica | [patente.ar/multas-en-salta](https://patente.ar/multas-en-salta) |
| Slug publico | multas-en-salta |
| Referencia de integracion | infracciones-salta |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Tribunal Administrativo de Faltas de la Municipalidad de Salta |
| Host oficial | municipalidadsalta.gob.ar |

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
Idempotency-Key: multas-en-salta-demo-001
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

- Organismo o fuente informativa: Tribunal Administrativo de Faltas de la Municipalidad de Salta
- Direccion publicada: Av. Paraguay N°1240, Salta
- Horario publicado: De 8:00 a 14:00. Cajas del Tribunal: de 8:00 a 13:00.
- Telefono o canal publicado: (0387) 416-0900 int. 1122
- Sitio oficial: [municipalidadsalta.gob.ar](https://municipalidadsalta.gob.ar/tramites/pago-y-descargo-de-multas/)


## Contexto del organismo

Juzga las infracciones de tránsito de la ciudad capital. Tiene cinco Juzgados de Faltas y una Cámara de Apelaciones. En el resto de la Provincia, cada municipio tiene su propio juzgado. Si no sabés cuál lleva tu acta, lo informan en el interno 1122. Datos verificados el 31/12/2026 en municipalidadsalta.gob.ar.


## Pago online

Emitís la boleta en rentas.dgrmsalta.gov.ar y la pagás con tarjeta, Pago Mis Cuentas o Interbanking. La Municipalidad también ofrece un plan de facilidades.


## Pago presencial

En las cajas del Tribunal (Av. Paraguay 1240, de 8:00 a 13:00), en las cajas municipales del Centro Cívico (de 8:00 a 19:30), Rapipago, Pago Fácil y Cobro Express. Aceptan efectivo, débito, crédito y QR.


## Pago voluntario o descuento

Las faltas leves tienen un 50 % de descuento sobre el monto mínimo si las pagás dentro de los 30 días hábiles de notificado (Decreto municipal 1010/2018). Las graves no tienen pago voluntario: el monto lo fija el juez. Si presentás un descargo y lo rechazan, perdés el descuento.


## Descargo

Se presenta una nota dirigida al juez que lleva tu acta. En las fotomultas, el juzgado figura en el acta.


## Pasos de descargo

- **Tenés 30 días hábiles:** Es el plazo que da la Municipalidad para las multas de la capital, desde la fecha de la infracción.
- **Juntá la documentación:** Nota de descargo, DNI del titular, cédula, título del vehículo y las pruebas. Si lo mandás por correo, sumá la licencia y el seguro.
- **Presentalo:** En persona, por duplicado, en Av. Paraguay 1240, o por correo a coordinacion.taf@municipalidadsalta.gob.ar.
- **Audiencia y resolución:** Si el Tribunal admite la causa, te cita con 5 días hábiles para comparecer. Si no vas, puede declararte rebelde y dictar sentencia (Ordenanza 14.136, arts. 68, 70 y 71). Podés apelar ante la Cámara del Tribunal.


## Plazos

En la capital rigen el Código de Tránsito (Ordenanza 14.395) y el Código de Procedimientos de Faltas (Ordenanza 14.136).


## Plazos operativos

- **Plazo para pagar con descuento:** 30 días hábiles desde la notificación, en faltas leves (Decreto municipal 1010/2018).
- **Plazo para presentar descargo:** En la capital, 30 días hábiles desde la infracción. En las actas de la Policía de la Provincia, 5 días desde que se labró el acta (Decreto 2531/06, art. 16).
- **Plazo para pagar una condena:** 5 días hábiles desde que te notifican la sentencia. Después pasa a cobro judicial.
- **Prescripción:** 2 años para faltas leves y 5 años para faltas graves y para la sanción firme (Ordenanza 14.395, Anexo I, art. 90).


## Rutas, controles y SINAI

El Tribunal de Faltas de la capital sólo juzga las multas de la Municipalidad de Salta. Si te la hizo la Policía de la Provincia u otro municipio, no va a aparecer en Rentas: buscala en SINAI, por patente o documento, o usá el contacto que trae la notificación. Referencia nacional: [SINAI](https://consultainfracciones.seguridadvial.gob.ar).


## Controles frecuentes

- Actas de la Policía de la Provincia
- Actas de otros municipios adheridos



## Compra venta y riesgo operativo

Las multas en situación regular no frenan la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda no se borra con la venta. Buscá la patente antes de firmar y acordá quién la paga.




## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Departamentos y ciudades de la Provincia de Salta

Esta guía aplica para infracciones de tránsito en toda la Provincia de Salta

- Salta (Capital)
- San Ramón de la Nueva Orán
- Tartagal
- Metán
- Cafayate
- Rosario de la Frontera
- General Güemes
- Embarcación
- Cerrillos
- Vaqueros


## Jurisdicciones cercanas o relacionadas

- [Información de multas en Vaqueros](https://patente.ar/multas-en-vaqueros)
- [Consultar multas en Tucumán por patente](https://patente.ar/multas-en-tucuman)
- [Consultar multas nacionales en SINAI](https://patente.ar/multas-en-sinai)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas de tránsito en Salta por patente?

Entrá a Rentas Municipal, sección Automotor, «Multas de tránsito», y escribí el dominio sin espacios ni guiones. Vas a ver las pendientes de la capital y podés emitir la boleta. Si no aparece, buscá la patente también en SINAI.

### ¿Cómo consultar multas en Salta con DNI?

El portal de la Municipalidad no busca por DNI: pide la patente. Por documento podés buscar en SINAI las actas de la Policía y de los municipios adheridos.

### ¿Dónde queda el Tribunal de Faltas de Salta?

En Av. Paraguay 1240, en el Centro Cívico Municipal, de 8:00 a 14:00. Teléfono (0387) 416-0900; en el interno 1122 te dicen qué juzgado lleva tu acta.

## Probar Salta en Playground

Para validar una consulta de multas en Salta, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Salta](https://patente.ar/multas-en-salta)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
