---
title: "API multas en Misiones por patente"
description: "Documentacion para integrar consulta de multas de transito en Misiones por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-misiones/
---

# API multas en Misiones por patente

Las multas de rutas de Misiones se consultan en Monitoreo Vial, el portal de la Provincia, con la patente o el número de acta. Posadas, Oberá y otras ciudades llevan las suyas aparte.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-misiones`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-misiones`.

## Resumen local

Dónde consultar las multas de Misiones: Monitoreo Vial para las fotomultas de ruta, y Posadas y Oberá aparte. Cómo pagar, libre deuda y descargo.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Misiones |
| Pagina publica | [patente.ar/multas-en-misiones](https://patente.ar/multas-en-misiones) |
| Slug publico | multas-en-misiones |
| Referencia de integracion | infracciones-misiones |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Unidad Administrativa de Control de Infracciones (UACI) de Misiones |
| Host oficial | monitoreovialmisiones.info |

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
Idempotency-Key: multas-en-misiones-demo-001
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

- Organismo o fuente informativa: Unidad Administrativa de Control de Infracciones (UACI) de Misiones
- Direccion publicada: Av. Comandante Espora 2248, Posadas
- Horario publicado: Atención presencial: lunes a viernes de 7:00 a 16:30. Teléfono: lunes a viernes de 7:00 a 20:00.
- Telefono o canal publicado: 0800-220-8224
- Sitio oficial: [monitoreovialmisiones.info](https://monitoreovialmisiones.info/#/)


## Contexto del organismo

Es el organismo del Ministerio de Gobierno que resuelve las infracciones de rutas provinciales y nacionales, creado por la Ley XVIII N.º 40. Las de calles van al tribunal de faltas de cada municipio; el de Posadas está en San Martín 1555. Correo de la UACI: callcenter@misiones.gov.ar. Datos verificados el 31/12/2026 en Monitoreo Vial.


## Pago online

En Monitoreo Vial se pagan las actas de ruta y se puede pedir un convenio para pagarlas en partes. Las de Posadas se pagan con Pago Mis Cuentas, Red Link, Mercado Pago o tarjeta.


## Pago presencial

En Posadas, en las cajas municipales, el Tribunal de Faltas, Rapipago, Pago Fácil, Cobro Express y Banco Macro. En Oberá, en efectivo en el Edificio Municipal (Jujuy 58) o con tarjeta en la oficina de infracciones.


## Pago voluntario o descuento

En las actas de ruta, el pago voluntario tiene un 50 % de reducción y vale hasta el vencimiento del cupón que llega con la notificación. Si no te llegó o llegó vencida, la UACI permite pedir una prórroga por única vez, con el mismo descuento más gastos administrativos. En Posadas el descuento es de hasta el 50 % del mínimo antes de la sentencia (Ordenanza X – N.º 19, art. 52), y en Oberá, del 40 % dentro de los 30 días.


## Descargo

Para las actas de ruta, el descargo se presenta sólo online, en Monitoreo Vial. En una multa municipal, va al tribunal de faltas de esa ciudad.


## Pasos de descargo

- **Hacelo antes de que venza el cupón:** Ese es el plazo para pagar con descuento o pedir que intervenga la UACI (Ley XVIII N.º 40, art. 16).
- **Cargá la documentación:** DNI, cédula del vehículo, domicilio, correo o celular y las pruebas. Si no sos el titular, sumá el poder o lo que acredite que tenés el vehículo.
- **Audiencia:** Te escucha un controlador administrativo. No hace falta abogado. Puede archivar el acta o fijar la multa, incluso en cuotas (arts. 13, 15 y 18).
- **Si no estás de acuerdo:** Tenés 5 días hábiles desde la notificación para pedir que el caso pase a la Justicia provincial (art. 21).


## Plazos

Las actas de ruta siguen la Ley XVIII N.º 40 de Misiones y la Ley nacional 24.449.


## Plazos operativos

- **Plazo para pagar o presentar descargo:** Hasta el vencimiento del cupón de pago que viene con la notificación (Ley XVIII N.º 40, art. 16).
- **Si no te presentás:** El controlador fija la multa de oficio. Tenés 5 días hábiles para aceptarla o rechazarla, y el silencio cuenta como aceptación (arts. 19 y 20).
- **Prescripción de la infracción:** 2 años para faltas leves y 5 años para faltas graves (Ley nacional 24.449, art. 89, por adhesión de la Ley XVIII N.º 29).
- **Prescripción de la multa firme:** 5 años para la sanción (Ley nacional 24.449, art. 89).


## Rutas, controles y SINAI

Una fotomulta en una ruta la juzga la UACI aunque el radar esté dentro de una ciudad (Ley XVIII N.º 40, art. 9), y se ve en Monitoreo Vial. SINAI sirve para las localidades adheridas al sistema nacional, como Eldorado, Puerto Rico, Puerto Esperanza y Campo Viera, y para otras provincias. Referencia nacional: [SINAI](https://consultainfracciones.seguridadvial.gob.ar).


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

## Departamentos y ciudades de la Provincia de Misiones

Esta guía aplica para infracciones de tránsito en toda la Provincia de Misiones

- Posadas
- Oberá
- Eldorado
- Puerto Iguazú
- Apóstoles
- Leandro N. Alem
- San Vicente
- Montecarlo
- Aristóbulo del Valle
- Jardín América


## Jurisdicciones cercanas o relacionadas

- [Información de multas en Posadas](https://patente.ar/multas-en-posadas)
- [Información de multas en Puerto Iguazú](https://patente.ar/multas-en-puerto-iguazu)
- [Información de multas en El Alcázar](https://patente.ar/multas-en-el-alcazar)
- [Información de multas en Colonia Victoria](https://patente.ar/multas-en-colonia-victoria)
- [Consultar multas en Corrientes por patente](https://patente.ar/multas-en-corrientes)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en Misiones por patente?

En Monitoreo Vial, elegí «Dominio» y escribí la patente: vas a ver las actas de rutas. Después repetí la búsqueda en las ciudades por donde pasaste. Una patente sin deuda en la Provincia puede tener actas en Posadas o en Oberá.

### ¿Cómo consultar multas en Misiones por DNI?

Monitoreo Vial y Posadas no buscan por DNI. Por documento podés buscar en SINAI las actas de las localidades adheridas al sistema nacional.

### ¿Dónde están los radares de Misiones?

La mayoría, sobre la ruta nacional 12: Gobernador Roca, El Alcázar, Colonia Victoria y Puerto Iguazú. También hay en el acceso al Parque Nacional Iguazú y dos en la Avenida Costanera de Posadas. Según un relevamiento del 09/09/2026, son 13 equipos fijos.

## Probar Misiones en Playground

Para validar una consulta de multas en Misiones, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Misiones](https://patente.ar/multas-en-misiones)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
