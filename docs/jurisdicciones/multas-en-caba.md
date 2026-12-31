---
title: "API multas en CABA por patente"
description: "Documentacion para integrar consulta de multas de transito en CABA por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-caba/
---

# API multas en CABA por patente

Las infracciones de CABA se consultan en el sitio del Gobierno de la Ciudad, con la patente o el documento. Si pagás dentro de los 40 días de notificado, tenés 50 % de descuento.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-caba`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-caba`.

## Resumen local

Dónde consultar las infracciones de CABA por patente o DNI, cómo pagarlas con 50% de descuento dentro de los 40 días y cómo pedir un controlador de faltas.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | CABA |
| Pagina publica | [patente.ar/multas-en-caba](https://patente.ar/multas-en-caba) |
| Slug publico | multas-en-caba |
| Referencia de integracion | infracciones-caba |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Dirección General de Administración de Infracciones (DGAI) |
| Host oficial | buenosaires.gob.ar |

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
Idempotency-Key: multas-en-caba-demo-001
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

- Organismo o fuente informativa: Dirección General de Administración de Infracciones (DGAI)
- Direccion publicada: Av. Regimiento de Patricios 65, CABA
- Horario publicado: Lunes a viernes de 8:00 a 19:30, con turno previo
- Telefono o canal publicado: (011) 5030-9860 / 147 (línea de la Ciudad) / WhatsApp Boti +54 9 11 5050-0147
- Sitio oficial: [buenosaires.gob.ar](https://buenosaires.gob.ar)


## Contexto del organismo

Es el organismo del Gobierno de la Ciudad que administra las infracciones. Las faltas se rigen por la Ley 451 y las resuelve un controlador administrativo de faltas (Ley 1217, art. 18), por videollamada o en persona. Datos verificados el 31/12/2026 en buenosaires.gob.ar; el correo de contacto es consultasdgai@buenosaires.gob.ar.


## Pago online

En buenosaires.gob.ar, Mercado Pago, Pago Mis Cuentas, Bapro Pagos y Provincia Net, con débito o crédito. El pago voluntario se acredita en el momento; el de un legajo puede demorar hasta 24 horas.


## Pago presencial

En efectivo en Pago Fácil, Rapipago, Banco Ciudad y Banco Provincia. Si ya pasaste por un controlador, el comprobante de legajo también se paga con tarjeta de crédito en las sedes comunales.


## Pago voluntario o descuento

Pagás la mitad durante los 40 días corridos desde la notificación. No podés usarlo si en los 365 días anteriores ya tuviste tres sanciones o pagos voluntarios por faltas de tránsito. La Ley 7.017, publicada el 20/11/2026, empieza a regir 60 días hábiles después: desde entonces quedan afuera las faltas que descuentan 10 o 20 puntos, como manejar alcoholizado o pasar más de un 30 % el límite de velocidad.


## Descargo

Se hace en una audiencia con un controlador de faltas. Al pedirla perdés el 50 % del pago voluntario, y el controlador resuelve todas las actas asociadas a tu DNI o a la patente.


## Pasos de descargo

- **Pedí la audiencia:** Por videollamada, con turno en Boti (WhatsApp +54 9 11 5050-0147), o en persona, con turno web, en Av. Regimiento de Patricios 65 o en una sede comunal.
- **Prepará la documentación:** DNI vigente, frente y dorso, y cédula verde o azul. Sumá las fotos o comprobantes que respalden tu descargo.
- **Presentate dentro de los 40 días:** Si el controlador confirma la falta, pagás el 75 %. Si dejás pasar el plazo sin pagar ni pedir audiencia, resuelve sin escucharte y pagás el total (Ley 1217, arts. 13 y 23).
- **Si no estás de acuerdo:** Podés llevar la resolución ante la Justicia Penal, Contravencional y de Faltas de la Ciudad (Ley 1217).


## Plazos

CABA tiene su propio régimen: la Ley 451 de faltas y la Ley 1217 de procedimiento.


## Plazos operativos

- **Plazo para notificarte:** 60 días corridos desde la infracción (Ley 1217, art. 13).
- **Plazo para pagar con descuento o pedir audiencia:** 40 días corridos desde la notificación.
- **Prescripción de la acción por faltas:** 5 años desde que se cometió la falta (Ley 451, art. 15). La citación notificada para comparecer interrumpe el plazo (art. 16).
- **Prescripción de la multa firme:** 2 años desde que queda firme la resolución del controlador (Ley 451, art. 37). La demanda para cobrar el certificado de deuda interrumpe el plazo.


## Rutas, controles y SINAI

Las autopistas 25 de Mayo, Perito Moreno, Cámpora, Dellepiane e Illia son de la red de la Ciudad (Ley 3060): sus multas están en la consulta porteña, no en SINAI. La Ciudad sólo ve sus propias actas. Para las de otras provincias adheridas al sistema nacional, buscá en SINAI. Referencia nacional: [SINAI](https://consultainfracciones.seguridadvial.gob.ar).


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

## Barrios y zonas de la Ciudad de Buenos Aires

Esta guía aplica para infracciones de tránsito en toda la Ciudad Autónoma de Buenos Aires

- Microcentro
- Palermo
- Recoleta
- Belgrano
- Caballito
- Almagro
- Villa Crespo
- Flores
- Boedo
- San Telmo


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Buenos Aires (Provincia) por patente](https://patente.ar/multas-en-buenos-aires)
- [Consultar multas en Vicente López por patente](https://patente.ar/multas-en-vicente-lopez)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en Lanús por patente](https://patente.ar/multas-en-lanus)
- [Consultar multas en La Matanza por patente](https://patente.ar/multas-en-la-matanza)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en CABA por patente?

Entrá a la consulta de infracciones de buenosaires.gob.ar, elegí «Dominio» y escribí la patente sin espacios. También podés hacerlo por Boti. Si hay actas, descargás el comprobante de pago; si no hay, el libre deuda.

### ¿Cómo consultar multas en CABA por DNI?

En la misma consulta, eligiendo el tipo de documento. Si tu DNI es menor a 10.000.000, cargalo como LE o LC. Por documento ves lo que está a tu nombre y tu puntaje; por patente, lo que pesa sobre el auto.

### ¿Las multas de las autopistas porteñas son de la Ciudad?

Sí: 25 de Mayo, Perito Moreno, Cámpora, Dellepiane e Illia. Cuando la autopista entra en la Provincia, la infracción pasa a InfraccionesBA.

## Probar CABA en Playground

Para validar una consulta de multas en CABA, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en CABA](https://patente.ar/multas-en-caba)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
