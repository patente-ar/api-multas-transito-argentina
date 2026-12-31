---
title: "API multas en Santa Fe por patente"
description: "Documentacion para integrar consulta de multas de transito en Santa Fe por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-santa-fe/
---

# API multas en Santa Fe por patente

Las multas de rutas de Santa Fe se consultan en el Juzgado Virtual de la Provincia y las de la ciudad de Santa Fe, en su Tribunal Web. Los dos buscan por patente o por documento.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-santa-fe`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-santa-fe`.

## Resumen local

Dónde consultar las multas de Santa Fe por patente o DNI: Juzgado Virtual para las de ruta y Tribunal Web para la ciudad. Pago con 50% y libre multa.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Santa Fe |
| Pagina publica | [patente.ar/multas-en-santa-fe](https://patente.ar/multas-en-santa-fe) |
| Slug publico | multas-en-santa-fe |
| Referencia de integracion | infracciones-santa-fe |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Agencia Provincial de Seguridad Vial y Juzgados de Faltas Municipales |
| Host oficial | santafe.gob.ar |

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
Idempotency-Key: multas-en-santa-fe-demo-001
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

- Organismo o fuente informativa: Agencia Provincial de Seguridad Vial y Juzgados de Faltas Municipales
- Direccion publicada: Casa de Gobierno, 3 de Febrero 2649, Santa Fe Capital
- Horario publicado: Lunes a viernes de 8:00 a 13:00. La línea 0800 atiende de 8:00 a 18:00.
- Telefono o canal publicado: 0800-777-0801 (línea general del Gobierno de Santa Fe)
- Sitio oficial: [santafe.gob.ar](https://www.santafe.gob.ar)


## Contexto del organismo

La Agencia Provincial de Seguridad Vial (APSV) controla las rutas, y esas actas las juzgan los jueces de faltas de tránsito provinciales (Ley 13.169, art. 139) o los juzgados municipales y comunales en los que la Provincia delega (art. 141). Las de calles las juzga cada municipio. El teléfono es la línea general del Gobierno, verificada el 25/11/2026 en santafe.gob.ar.


## Pago online

El cupón provincial también se paga por la red Link, y desde el Juzgado Virtual podés armar un plan de pagos. La ciudad de Santa Fe y Rosario cobran en su propio sistema.


## Pago presencial

El cupón del Juzgado Virtual se paga en el Nuevo Banco de Santa Fe o en Santa Fe Servicios. Las multas municipales, donde indique cada juzgado de faltas.


## Pago voluntario o descuento

En las multas provinciales, si reconocés la infracción pagás la mitad del valor mínimo (Ley 13.169, art. 27). Vale como sanción firme. No corre en las faltas que la ley excluye, como superar la velocidad máxima por más de 20 km/h (art. 102).


## Descargo

Se presenta ante el juzgado donde está radicada la causa. El Juzgado Virtual te dice cuál es.


## Pasos de descargo

- **Mirá la fecha de la notificación:** La ley provincial no fija una cantidad de días: vale el plazo que indique tu notificación. Si no te defendés, pueden declararte rebelde y resolver sin más trámite (Ley 13.169, art. 143).
- **Juntá las pruebas:** Copia del acta, DNI, licencia y todo lo que respalde tu versión: fotos, comprobantes o la denuncia de venta.
- **Presentalo:** Ante el juzgado que figura en el acta. Si vivís a más de 60 km, podés defenderte por escrito o pedir que resuelva el juez de tu zona (Ley 13.169, art. 142).
- **Si la multa es de una ciudad:** El descargo va al juzgado de faltas de ese municipio. Rosario lo recibe online con Perfil Digital.


## Plazos

Las multas provinciales siguen el Código de Faltas de Tránsito de Santa Fe, la Ley 13.169.


## Plazos operativos

- **Plazo para presentar descargo:** El que indique la notificación del acta.
- **Prescripción de la infracción:** 2 años para faltas leves y 5 años para faltas graves (Ley 13.169, art. 35).
- **Prescripción de la multa firme:** 5 años para la sanción (Ley 13.169, art. 36).


## Rutas, controles y SINAI

Una infracción en una ruta es provincial aunque haya sido en el tramo que cruza Rosario, Rafaela o cualquier otra ciudad (Ley 13.169, art. 139). En el Juzgado Virtual podés verla, reimprimir la notificación y generar el cupón de pago. Referencia: [www.santafe.gob.ar](https://www.santafe.gob.ar/index.php/web/content/view/full/204363/(subtema)/93816).


## Controles frecuentes

- Fotomultas en rutas
- Exceso de velocidad
- Controles de la APSV



## Compra venta y riesgo operativo

Las multas en situación regular no frenan la transferencia (artículo 9 del Régimen Jurídico del Automotor), pero la deuda no se borra con la venta. Buscá la patente antes de firmar y acordá quién la paga.




## Flujo recomendado

1. Normalizar la patente antes de llamar a la API.
2. Enviar `Idempotency-Key` para reintentos seguros.
3. Guardar `requestId` para conciliacion.
4. Validar la firma HMAC SHA-256 del webhook.
5. Relacionar el resultado con la orden, cliente, vehiculo o legajo interno.

## Departamentos y ciudades de la Provincia de Santa Fe

Esta guía aplica para infracciones de tránsito en toda la Provincia de Santa Fe

- Rosario
- Santa Fe (Capital)
- Rafaela
- Reconquista
- Venado Tuerto
- Villa Constitución
- Villa Gobernador Gálvez
- Avellaneda
- Esperanza
- Casilda


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Rosario por patente](https://patente.ar/multas-en-rosario)
- [Consultar multas en Venado Tuerto por patente](https://patente.ar/multas-en-venado-tuerto)
- [Consultar multas nacionales en SINAI](https://patente.ar/multas-en-sinai)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en Santa Fe por patente?

Para las de ruta, entrá al Juzgado Virtual y escribí el dominio. Para las de calles, buscá en la ciudad donde manejaste: Santa Fe capital tiene el Tribunal Web y Rosario, su propia consulta. Una búsqueda sin resultados en un sistema no dice nada de los otros.

### ¿Cómo consultar multas en Santa Fe por DNI?

El Juzgado Virtual acepta DNI o CUIT además de la patente. El Tribunal Web de la capital y la consulta de Rosario también buscan por persona.

### ¿Dónde saco el libre de multas en Santa Fe?

No hay uno único. La ciudad de Santa Fe lo emite en su Oficina Virtual, con la ficha «Libre de multas». Rosario, desde su consulta de multas. Antes de pedirlo, preguntá si lo necesitás por patente o por persona.

## Probar Santa Fe en Playground

Para validar una consulta de multas en Santa Fe, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Santa Fe](https://patente.ar/multas-en-santa-fe)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
