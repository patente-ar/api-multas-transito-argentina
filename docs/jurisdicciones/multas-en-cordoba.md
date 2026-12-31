---
title: "API multas en Córdoba por patente"
description: "Documentacion para integrar consulta de multas de transito en Córdoba por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-cordoba/
---

# API multas en Córdoba por patente

Qué organismo resuelve las multas de tránsito en Córdoba, cómo pagarlas, dónde presentar un descargo y qué plazos rigen.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-cordoba`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-cordoba`.

## Resumen local

Cómo consultar y pagar multas de tránsito en Córdoba. Policía Caminera, Ley 8560, descuento por pago voluntario y pago online en Rentas.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Córdoba |
| Pagina publica | [patente.ar/multas-en-cordoba](https://patente.ar/multas-en-cordoba) |
| Slug publico | multas-en-cordoba |
| Referencia de integracion | infracciones-cordoba |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Policía Caminera de Córdoba |
| Host oficial | transito.cba.gov.ar |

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
Idempotency-Key: multas-en-cordoba-demo-001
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

- Verificación de infracciones de tránsito pendientes
- Detalle de cada acta o boleta
- Fecha y tipo de infracción
- Monto de la multa en Unidades Fijas (UF)
- Estado de pago y vencimientos

La disponibilidad efectiva por API puede depender del contrato, la fuente activa, el estado operativo del organismo y el flujo asincronico configurado para la cuenta.


## Fuente local y canales oficiales

- Organismo o fuente informativa: Policía Caminera de Córdoba
- Sitio oficial: [transito.cba.gov.ar](https://transito.cba.gov.ar)


## Contexto del organismo

La Policía Caminera de la Provincia de Córdoba labra las actas en rutas, autopistas y caminos provinciales con la Ley provincial de tránsito 8560. El juzgado que interviene en tu caso figura en el acta. Las multas cometidas dentro del ejido urbano de cada municipio se gestionan en su Tribunal o Juzgado de Faltas Municipal. Si preferís evitar la fila, consultá tus multas en Córdoba online desde Patente.ar antes de acercarte.


## Pago online

La página oficial de la Policía Caminera enlaza el pago online de sus multas a Rentas Córdoba (rentascordoba.gob.ar). Si tu acta es de otra autoridad, usá el canal que indique la notificación.


## Pago presencial

El pago presencial puede hacerse en las oficinas de la Policía Caminera o en bancos habilitados (Banco de Córdoba, Banco Nación) y entidades de cobro (Rapipago, Pago Fácil) con la boleta generada online.


## Pago voluntario o descuento

Si tu acta admite pago voluntario y pagás dentro del plazo que fija la notificación, tenés una reducción del 50% del monto mínimo del Codificador de Infracciones (Ley provincial 8560, art. 5, según la Ley 9688 de 2009). No rige para las faltas que pueden llevar a la suspensión de la licencia ni para las de transporte escolar o de mercancías peligrosas.


## Descargo

Si considerás que una multa fue mal labrada o tenés argumentos para impugnarla, podés presentar un descargo ante el juzgado que indique el acta. Antes de ir, consultá tus multas en la Provincia de Córdoba desde Patente.ar para tener el detalle de cada acta. El procedimiento general es:


## Pasos de descargo

- **Presentarte dentro del plazo:** Presentá el descargo dentro del plazo que indique la notificación del acta.
- **Reunir la documentación:** Llevá copia del acta de infracción, DNI, licencia de conducir y toda la documentación que respalde tu descargo.
- **Presentar el escrito:** Podés redactar el descargo por escrito explicando los motivos y presentarlo en la mesa de entradas del juzgado que indique el acta.
- **Resolución:** El juzgado evaluará tu descargo y emitirá una resolución. En caso de rechazo, podés apelar ante la instancia correspondiente.


## Plazos

Las multas de tránsito en la Provincia de Córdoba siguen los plazos de la Ley Provincial de Tránsito 8560.


## Plazos operativos

- **Plazo para presentar descargo:** El que indique la notificación del acta.
- **Prescripción de la infracción:** 3 años desde el día siguiente al hecho, sea la falta leve, grave o muy grave (Ley provincial 8560, art. 123).
- **Prescripción de la multa firme:** 2 años para iniciar el cobro judicial desde que la resolución queda firme (Ley provincial 8560, art. 123 bis).


## Rutas, controles y SINAI

En las rutas provinciales y nacionales que cruzan Córdoba rige la Ley provincial de tránsito 8560, y es la que aplica la Policía Caminera en sus controles. Sus multas se pagan online en Rentas Córdoba. Si el acta la labró otra autoridad, el organismo emisor figura en el acta; si esa jurisdicción está adherida al sistema nacional, podés consultarla en SINAI. Referencia: [www.rentascordoba.gob.ar](https://www.rentascordoba.gob.ar/emisiontributaria/ver-y-pagar/caminera).


## Controles frecuentes

- Foto-radares
- Exceso de velocidad en rutas
- Controles provinciales



## Compra venta y riesgo operativo

Si estás por comprar o vender un vehículo en Córdoba, es fundamental verificar que no tenga multas de tránsito pendientes. Las multas en situación regular no impiden inscribir la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda sigue existiendo: conviene acordar quién la paga antes de firmar.


## Puntos a revisar antes de operar

- Las multas en situación regular no frenan la transferencia en el Registro
- En la consulta por patente pueden aparecer multas que el vendedor no declaró
- Verificar multas antes de la compra evita sorpresas y gastos no previstos


## Consulta web usada como referencia

- **Ingresá el dominio:** Escribí la patente del vehículo en el buscador de Patente.ar (formato viejo o nuevo: ABC123 o AB123CD).
- **Verificación automática:** Nuestro sistema consulta en tiempo real las infracciones registradas en Policía Caminera de Córdoba de la Provincia de Córdoba.
- **Revisá el resultado:** Vas a ver el detalle de cada acta o boleta: fecha, tipo de infracción, monto y estado de pago.
- **Descargá tu informe:** Podés descargar un informe completo con todas las multas del vehículo en Córdoba y otros municipios.


## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Departamentos y ciudades de la Provincia de Córdoba

Esta guía aplica para infracciones de tránsito en toda la Provincia de Córdoba

- Córdoba (Capital)
- Río Cuarto
- Villa María
- Villa Carlos Paz
- San Francisco
- Río Tercero
- Bell Ville
- Marcos Juárez
- Cosquín
- Alta Gracia


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en CABA por patente](https://patente.ar/multas-en-caba)
- [Consultar multas en Lanús por patente](https://patente.ar/multas-en-lanus)
- [Consultar multas en Lomas de Zamora por patente](https://patente.ar/multas-en-lomas-de-zamora)


## Preguntas frecuentes para integradores

### ¿Cómo puedo saber si tengo multas en Córdoba?

Podés consultar si tu vehículo tiene multas de tránsito en Córdoba ingresando la patente en Patente.ar. Nuestro sistema verifica automáticamente las infracciones registradas en Policía Caminera de Córdoba y te muestra el detalle de cada acta pendiente.

### ¿Qué necesito para consultar multas en Córdoba?

Solo necesitás el número de patente (dominio) del vehículo. Aceptamos tanto el formato de patente vieja (ABC123) como el formato nuevo Mercosur (AB123CD).

### ¿Cómo consultar multas en Córdoba por DNI?

Sí, las de la Policía Caminera. Rentas Córdoba (rentascordoba.gob.ar) las busca por patente, DNI, CUIT o número de acta. Cada municipio cobra las suyas y tiene su propia consulta. En Patente.ar la búsqueda es por patente.

## Probar Córdoba en Playground

Para validar una consulta de multas en Córdoba, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Córdoba](https://patente.ar/multas-en-cordoba)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
