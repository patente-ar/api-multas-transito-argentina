---
title: "API multas en Rosario por patente"
description: "Documentacion para integrar consulta de multas de transito en Rosario por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-rosario/
---

# API multas en Rosario por patente

Las multas de Rosario se consultan en rosario.gob.ar con la patente, el DNI o el CUIT. Las de rutas que cruzan la provincia van aparte, en el Juzgado Virtual de Santa Fe.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-rosario`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-rosario`.

## Resumen local

Dónde consultar las multas de Rosario por patente, DNI o CUIT, cómo pagarlas con hasta 50% de quita, sacar el libre multa y hacer el descargo virtual.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Rosario |
| Pagina publica | [patente.ar/multas-en-rosario](https://patente.ar/multas-en-rosario) |
| Slug publico | multas-en-rosario |
| Referencia de integracion | infracciones-rosario |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Tribunal Municipal de Faltas de Rosario |
| Host oficial | rosario.gob.ar |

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
Idempotency-Key: multas-en-rosario-demo-001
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

- Organismo o fuente informativa: Tribunal Municipal de Faltas de Rosario
- Direccion publicada: Oficinas en cada CMD: Centro (G. Wheelwright 1486), Norte (I. Warnes 1917), Noroeste (Provincias Unidas 150 Bis), Oeste (J. D. Perón 4602), Sudoeste (Francia 4435) y Sur (J. E. Uriburu 637)
- Horario publicado: Lunes a viernes de 8:00 a 13:30 hs (Servicios Públicos 8:00 a 14:00 hs)
- Telefono o canal publicado: (0341) 480-2999 (CMD Centro) / 480-7680 (CMD Noroeste) / 480-6822 (CMD Norte)
- Sitio oficial: [rosario.gob.ar](https://www.rosario.gob.ar)


## Contexto del organismo

Atiende con turno en los seis Centros Municipales de Distrito (CMD) y juzga las infracciones de la ciudad. Con Perfil Digital, la cuenta de la Municipalidad, el descargo se hace online y sin costo.


## Pago online

Con cualquier tarjeta en la pasarela de rosario.gob.ar, con acreditación automática. Las multas ya juzgadas se pueden pagar en un pago o con un convenio de hasta 24 cuotas; hasta 10 no tienen interés.


## Pago presencial

En Munipagos, Santa Fe Servicios y Pago Fácil, o en la Oficina del Tribunal de Faltas de tu CMD. Los vehículos del corralón se retiran en Moreno 2480 y J. D. Perón 8070.


## Pago voluntario o descuento

En las faltas leves, pagás hasta un 50 % menos del valor mínimo si lo hacés en un solo pago antes del vencimiento. Si presentás un descargo, perdés la quita. Las multas están en UF, y cada UF vale lo que cuesta un litro de nafta súper.


## Descargo

Podés hacerlo online, con Perfil Digital, o en persona con turno en un CMD. No tiene costo, pero perdés el 50 % del pago voluntario.


## Pasos de descargo

- **Verificá tu identidad:** El descargo virtual pide un Perfil Digital con identidad verificada en rosario.gob.ar/perfil-digital.
- **Juntá las pruebas:** DNI, cédula del vehículo y todo lo que respalde tu versión: fotos, comprobantes o la denuncia de venta.
- **Presentalo:** Online desde rosario.gob.ar, o en la Oficina del Tribunal de Faltas del CMD, con turno. Las multas de transporte público se atienden en Montevideo 2849.
- **Esperá la resolución:** El juez de faltas resuelve y la respuesta queda en tu Perfil Digital.


## Plazos

Rosario aplica su Código de Convivencia Ciudadana y la Ley nacional 24.449.


## Plazos operativos

- **Plazo para presentar descargo:** El que indique la notificación del acta. Si tiene pago voluntario, también podés presentarlo cuando vence el plazo con descuento.
- **Vigencia del libre multa:** 10 días hábiles administrativos.
- **Prescripción de la infracción:** 2 años para faltas leves y 5 años para faltas graves (Ley nacional 24.449, art. 89).
- **Prescripción de la multa firme:** 5 años para la sanción (Ley nacional 24.449, art. 89).


## Rutas, controles y SINAI

Las actas de rutas nacionales y provinciales las juzga la Provincia (Ley 13.169, art. 139) y se consultan en su Juzgado Virtual. Para un trámite presencial, la Municipalidad indica pedir turno en el Juzgado de multas provinciales. Referencia: [www.santafe.gob.ar](https://www.santafe.gob.ar/index.php/web/content/view/full/204363/(subtema)/93816).


## Controles frecuentes

- Fotomultas en rutas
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

## Barrios y zonas de Rosario

Esta guía aplica para infracciones de tránsito en toda la ciudad de Rosario

- Centro
- Pichincha
- Echesortu
- Fisherton
- Lourdes
- República de la Sexta
- Empalme Graneros
- Tablada
- Saladillo
- Tiro Suizo


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Santa Fe por patente](https://patente.ar/multas-en-santa-fe)
- [Consultar multas en Venado Tuerto por patente](https://patente.ar/multas-en-venado-tuerto)
- [Consultar multas nacionales en SINAI](https://patente.ar/multas-en-sinai)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en Rosario por patente?

En rosario.gob.ar, «Consultar multas de tránsito», elegí la búsqueda por patente. Muestra las infracciones de la ciudad asociadas a ese vehículo. Las de rutas se buscan aparte, en el Juzgado Virtual de la Provincia.

### ¿Cómo consultar multas en Rosario por DNI?

La misma consulta busca por DNI o CUIT. Trae las multas de esa persona con cualquier vehículo y las que cometieron terceros no identificados con un auto suyo.

### ¿Cómo saco el libre multa por patente en Rosario?

Desde la misma consulta: si no queda ninguna infracción pendiente, el sistema emite la constancia. Para comprar o vender un auto pedila por patente; para la licencia cuenta la de la persona. Dura 10 días hábiles administrativos.

## Probar Rosario en Playground

Para validar una consulta de multas en Rosario, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Rosario](https://patente.ar/multas-en-rosario)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
