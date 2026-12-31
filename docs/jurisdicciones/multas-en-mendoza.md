---
title: "API multas en Mendoza por patente"
description: "Documentacion para integrar consulta de multas de transito en Mendoza por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-mendoza/
---

# API multas en Mendoza por patente

Las multas de la Policía de Mendoza se consultan en el sistema provincial con la patente, el documento o el número de acta. Las municipales van aparte, y cada departamento pide un dato distinto.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-mendoza`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-mendoza`.

## Resumen local

Dónde consultar las multas de Mendoza: las de la Policía por patente o DNI y las de cada municipio con su propio enlace. 40% de descuento en 3 días.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Mendoza |
| Pagina publica | [patente.ar/multas-en-mendoza](https://patente.ar/multas-en-mendoza) |
| Slug publico | multas-en-mendoza |
| Referencia de integracion | infracciones-mendoza |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Juzgados Administrativos Municipales de Tránsito y Dirección de Seguridad Vial |
| Host oficial | sistemas.seguridad.mendoza.gov.ar |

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
Idempotency-Key: multas-en-mendoza-demo-001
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

- Organismo o fuente informativa: Juzgados Administrativos Municipales de Tránsito y Dirección de Seguridad Vial
- Telefono o canal publicado: 0800-800-84256 (VIALM)
- Sitio oficial: [sistemas.seguridad.mendoza.gov.ar](https://sistemas.seguridad.mendoza.gov.ar/webvialcaminera/servlet/com.pagosdeuda.wpdeudaonline)


## Contexto del organismo

La Ley 9024 reparte el trabajo: los juzgados viales de cada municipio juzgan las faltas de su territorio (art. 71) y las actas de la Policía las resuelven las Unidades de Resoluciones Viales de la Dirección de Seguridad Vial (art. 73). El juzgado que interviene figura en el acta. Los datos de abajo son los de la Provincia, verificados el 31/12/2026 en su portal de multas; el correo es gestionmulta-seg@mendoza.gov.ar.


## Pago online

En el sistema provincial, con tarjeta de crédito o débito, o por Link Pagos. El plan de pago se pide por correo a la Unidad de Resoluciones Viales, con una nota y la foto de la resolución. La Ciudad de Mendoza y los demás municipios cobran en su propio sistema.


## Pago presencial

Las provinciales se pagan en efectivo en Rapipago, Pago Fácil, Cobro Express o Provincia NET, con el boleto que sacás del sistema provincial. Las municipales, donde indique cada municipio.


## Pago voluntario o descuento

Pagás un 40 % menos si abonás dentro de los 3 días de hecha el acta (Ley 9024, art. 89). Pagar cierra la causa, pero no evita que la infracción quede en el registro de antecedentes (art. 115).


## Descargo

Va ante el juez municipal o la Unidad de Resoluciones Viales que figura en el acta.


## Pasos de descargo

- **Tenés 5 días hábiles:** Para presentar el descargo y ofrecer pruebas, si no pagaste en forma voluntaria (Ley 9024, art. 114, inc. 18).
- **Juntá la documentación:** DNI, cédula del vehículo, licencia, copia del acta y las pruebas. Si no manejabas vos, podés denunciar al responsable o demostrar que habías vendido el auto (art. 91).
- **Presentalo:** En persona en el juzgado vial del municipio, o por correo a la Unidad de Resoluciones Viales si el acta es de la Policía (Gran Mendoza Norte: uresvialnor@mendoza.gov.ar).
- **Resolución:** El juez decide sobre la prueba en 3 días y resuelve en hasta 5 días desde la presentación (Ley 9024, art. 116).


## Plazos

Mendoza tiene su propia ley de tránsito, la 9024, con plazos distintos de los nacionales.


## Plazos operativos

- **Plazo para pagar con descuento:** 3 días desde que se hizo el acta (Ley 9024, art. 89).
- **Plazo para presentar descargo:** 5 días hábiles, si no optaste por el pago voluntario (Ley 9024, art. 114, inc. 18).
- **Prescripción de la infracción:** 2 años para faltas leves, 3 para graves y 4 para gravísimas (Ley 9024, art. 94).
- **Prescripción de la multa firme:** 4 años para la sanción (Ley 9024, art. 94).


## Rutas, controles y SINAI

En Mendoza la Ley 9024 rige también en las rutas nacionales (art. 2), así que las actas de la Policía están en el sistema provincial. SINAI sirve para los departamentos adheridos, como Santa Rosa, Tunuyán y Tupungato, y para otras provincias. La Capital, Godoy Cruz, Guaymallén y Las Heras no están adheridas. Referencia nacional: [SINAI](https://consultainfracciones.seguridadvial.gob.ar).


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

## Departamentos de la Provincia de Mendoza

Esta guía aplica para infracciones de tránsito en toda la Provincia de Mendoza

- Capital (Ciudad de Mendoza)
- Godoy Cruz
- Guaymallén
- Las Heras
- Maipú
- Luján de Cuyo
- San Rafael
- General Alvear
- Malargüe
- San Martín


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en la Ciudad de Mendoza por patente](https://patente.ar/multas-en-mendoza-ciudad)
- [Consultar multas en Las Heras (Mendoza) por patente](https://patente.ar/multas-en-las-heras)
- [Consultar multas en San Juan por patente](https://patente.ar/multas-en-san-juan)
- [Consultar multas en San Luis por patente](https://patente.ar/multas-en-san-luis)
- [Consultar multas nacionales en SINAI](https://patente.ar/multas-en-sinai)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en Mendoza por patente?

Empezá por el sistema provincial, que muestra las actas de la Policía. Después buscá en el departamento donde manejaste: la Ciudad, Guaymallén, Las Heras, Maipú, San Martín, General Alvear y Malargüe aceptan la patente. Godoy Cruz, Lavalle y Luján de Cuyo, no.

### ¿Cómo consultar multas en Mendoza por DNI?

El sistema provincial busca por número de documento. También aceptan DNI o CUIT la Ciudad de Mendoza, Las Heras, Lavalle, Luján de Cuyo, Maipú, San Martín, General Alvear y Malargüe. En Godoy Cruz se busca con el CUIT y en Guaymallén no se puede buscar por persona.

### ¿Las multas de Mendoza se consultan en ATM?

No. ATM es el organismo de impuestos de la Provincia y entre sus trámites online emite boletos de pago, incluidos los de multas del Ministerio de Seguridad. Las actas se ven en el sistema provincial o en el de cada municipio. ATM atiende en Peltier 793, Capital, de lunes a viernes de 8:15 a 13:30 con turno, y en el 148, interno 1.

## Probar Mendoza en Playground

Para validar una consulta de multas en Mendoza, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Mendoza](https://patente.ar/multas-en-mendoza)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
