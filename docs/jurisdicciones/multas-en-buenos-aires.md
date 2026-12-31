---
title: "API multas en Provincia de Buenos Aires por patente"
description: "Documentacion para integrar consulta de multas de transito en Provincia de Buenos Aires por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-buenos-aires/
---

# API multas en Provincia de Buenos Aires por patente

Las multas de rutas y autopistas se consultan en InfraccionesBA, el sitio oficial de la Provincia, con la patente o el documento. Las de calles y avenidas las tiene cada municipio.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-buenos-aires`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-buenos-aires`.

## Resumen local

Dónde consultar las multas de la Provincia de Buenos Aires por patente o DNI, cómo pagarlas con 50% de descuento y ante qué juzgado hacer el descargo.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Provincia de Buenos Aires |
| Pagina publica | [patente.ar/multas-en-buenos-aires](https://patente.ar/multas-en-buenos-aires) |
| Slug publico | multas-en-buenos-aires |
| Referencia de integracion | infracciones-buenos-aires |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Justicia Administrativa de Infracciones de Tránsito de la Provincia de Buenos Aires |
| Host oficial | infraccionesba.gba.gob.ar |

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
Idempotency-Key: multas-en-buenos-aires-demo-001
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

- Organismo o fuente informativa: Justicia Administrativa de Infracciones de Tránsito de la Provincia de Buenos Aires
- Direccion publicada: Juzgado Provincial La Plata: Av. 7 N.º 540, entre 42 y 43. Las otras ocho sedes están arriba.
- Horario publicado: De 8:00 a 14:00 en La Plata, Mar del Plata, Bahía Blanca, Azul, Dolores y Moreno. De 8:30 a 14:30 en Chivilcoy, General Pacheco (con turno previo) y la Ciudad de Buenos Aires.
- Telefono o canal publicado: 0800-222-0024 (mesa de ayuda de InfraccionesBA)
- Sitio oficial: [infraccionesba.gba.gob.ar](https://infraccionesba.gba.gob.ar)


## Contexto del organismo

La creó la Ley 13.927 para juzgar las infracciones de rutas y autopistas de la Provincia. Tiene nueve juzgados: La Plata (Av. 7 N.º 540), Mar del Plata (Av. Independencia 2846, primer piso), Bahía Blanca (O’Higgins 247), Azul (España 581), Dolores (Castelli 265), Junín (atiende en Chivilcoy, Av. Avellaneda 23), Merlo (en Moreno, Av. Victorica 1128), San Isidro (en General Pacheco, Av. Boulogne Sur Mer 1275) y Lomas de Zamora (en la Ciudad de Buenos Aires, Av. Callao 237). Sedes y horarios verificados el 31/12/2026 en InfraccionesBA.


## Pago online

En InfraccionesBA, con débito, crédito, Debin o home banking (Red Link o Pago Mis Cuentas). El pago tarda unas 72 horas en acreditarse. Las cuotas las otorga el juez recién cuando vence el pago voluntario, y pedirlas implica reconocer la deuda y renunciar al descargo.


## Pago presencial

Con el cupón que genera InfraccionesBA, en Banco Provincia, Provincia Net, Rapipago, Pago Fácil o cajeros de la red Link. También se aceptan pagos en los Registros Seccionales del Automotor, por convenio con la DNRPA.


## Pago voluntario o descuento

El pago voluntario cuesta la mitad del monto mínimo de la infracción (Decreto 532/09, Anexo I, art. 33 b, texto del Decreto 1350/2018). En las fotomultas el vencimiento viene impreso; en las actas hechas a mano son 30 días hábiles. Pagar equivale a aceptar la falta. Vencido el plazo, el cupón sale actualizado y sin descuento. Si la notificación no llegó o llegó vencida, revisá en Mi Web si podés activar la prórroga, que conserva el 50 %.


## Descargo

El descargo de una multa provincial va al juzgado que figura en el acta, no al municipio. Para una municipal, buscá el juzgado de faltas de ese partido.


## Pasos de descargo

- **Mirá hasta cuándo tenés:** Cuando vence el pago voluntario empiezan a correr 15 días para presentarlo (Decreto 532/09, Anexo I, art. 35). La fecha exacta está en tu notificación.
- **Juntá los datos:** Número de causa, nombre del titular, DNI y patente, más las pruebas que tengas. Si ya habías vendido el auto, sumá la denuncia de venta.
- **Presentalo:** En persona o por escrito en el juzgado, o con el descargo web de InfraccionesBA. Si vivís a más de 60 km, podés mandarlo por correo postal.
- **Esperá la resolución:** Si el juez te condena, tenés 5 días desde la notificación para pedir revocatoria o apelar, y hay que fundarlo en el mismo pedido (Ley 13.927, art. 40).


## Plazos

Rigen la Ley 13.927 de la Provincia y la Ley nacional 24.449.


## Plazos operativos

- **Plazo para presentar descargo:** 15 días desde que vence el pago voluntario (Decreto 532/09, Anexo I, art. 35).
- **Licencia retenida:** 30 días corridos para presentarte en el juzgado. A los 90 días, la licencia se destruye.
- **Prescripción de la infracción:** 2 años para faltas leves y 5 años para faltas graves (Ley nacional 24.449, art. 89).
- **Prescripción de la multa firme:** 5 años para la sanción, sea la falta leve o grave (Ley nacional 24.449, art. 89).


## Rutas, controles y SINAI

Lo que define dónde se juzga una multa es la vía, no el partido que figura en el acta: si fue en una ruta o autopista, es provincial (Ley 13.927, art. 32). Si la ruta es nacional y vivís en una provincia adherida al sistema de cooperación, podés pedir que la juzgue el juez de tu domicilio. Referencia: [infraccionesba.gba.gob.ar](https://infraccionesba.gba.gob.ar).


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

- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en Bahía Blanca por patente](https://patente.ar/multas-en-bahia-blanca)
- [Consultar multas en Berisso por patente](https://patente.ar/multas-en-berisso)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en PBA (provincia de Buenos Aires) por patente?

Entrá a InfraccionesBA, elegí la búsqueda por dominio y escribí la patente. Vas a ver las actas de rutas y autopistas. Las de calles y avenidas están en el sistema de cada municipio. Si no sabés dónde fue, el informe de Patente.ar busca la patente en la Provincia y en los municipios que tiene integrados.

### ¿Cómo consultar multas en la provincia de Buenos Aires por DNI?

InfraccionesBA también busca por documento. Por patente ves lo que pesa sobre el vehículo; por documento, lo que está a tu nombre. En Patente.ar la búsqueda es por patente.

### ¿Las multas de la provincia de Buenos Aires se consultan en InfraccionesBA o en SINAI?

En InfraccionesBA, si fueron en una ruta o autopista de la Provincia. SINAI es la consulta nacional y sólo muestra lo que carga cada jurisdicción adherida.

## Probar Provincia de Buenos Aires en Playground

Para validar una consulta de multas en Provincia de Buenos Aires, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Provincia de Buenos Aires](https://patente.ar/multas-en-buenos-aires)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
