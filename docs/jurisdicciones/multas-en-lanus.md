---
title: "API multas en Lanús por patente"
description: "Documentacion para integrar consulta de multas de transito en Lanús por patente con la API de patente.ar."
permalink: /jurisdicciones/multas-en-lanus/
---

# API multas en Lanús por patente

Las multas de Lanús se consultan en el sistema del municipio con la patente o el documento, sin crear una cuenta. Las de rutas y autopistas están en InfraccionesBA, el sitio de la Provincia.

Esta pagina forma parte del repo publico [api-multas-transito-argentina](https://github.com/patente-ar/api-multas-transito-argentina) y funciona como documentacion tecnica para la jurisdiccion `multas-en-lanus`. La API usa el endpoint unico `POST /v1/consultas`, API key del producto `infracciones`, idempotencia y webhook de resultado. Referencia interna de cobertura: `infracciones-lanus`.

## Resumen local

Dónde consultar las multas de Lanús por patente o DNI sin crear una cuenta, cómo pagarlas con 50% de descuento y dónde queda el Tribunal de Faltas.

| Dato | Valor |
| --- | --- |
| Jurisdiccion | Lanús |
| Pagina publica | [patente.ar/multas-en-lanus](https://patente.ar/multas-en-lanus) |
| Slug publico | multas-en-lanus |
| Referencia de integracion | infracciones-lanus |
| Ultima actualizacion | 2026-12-31 |
| Organismo o fuente | Tribunal Municipal de Faltas de Lanús |
| Host oficial | lanus.gob.ar |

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
Idempotency-Key: multas-en-lanus-demo-001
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

- Organismo o fuente informativa: Tribunal Municipal de Faltas de Lanús
- Direccion publicada: Gobernador Felipe Llavallol 333, Lanús Oeste
- Horario publicado: Atención telefónica de 8:00 a 14:00
- Telefono o canal publicado: (011) 4357-5146 y (011) 4357-5100, internos 7285 y 7283
- Sitio oficial: [lanus.gob.ar](https://www.lanus.gob.ar)


## Contexto del organismo

Juzga las infracciones de las calles del partido, recibe los descargos y emite el libre deuda de multas de un vehículo. Dirección y teléfono verificados el 31/12/2026 en la guía de trámites de la Municipalidad.


## Pago online

Desde la misma consulta de Lanús elegís las actas y pagás con Mercado Pago, que acepta varias juntas, o con Net Pagos, que cobra de a una. Según el medio, el pago puede tardar hasta 15 días en figurar. Si pagaste dos veces la misma acta, el municipio tiene un trámite online de rectificación.


## Pago presencial

Por una multa municipal, consultá en el Tribunal de Faltas (Llavallol 333). Las provinciales se pagan con el cupón de InfraccionesBA en Banco Provincia, Provincia Net, Rapipago, Pago Fácil o cajeros de la red Link.


## Pago voluntario o descuento

Las actas que todavía admiten pago voluntario aparecen marcadas con «50 % DTO» y la fecha hasta la que vale. Para usarlo, la consulta pide llamar antes al Tribunal, de 8 a 14. Pagar equivale a aceptar la falta (Ley 13.927, art. 35, inc. g).


## Descargo

Se presenta ante el Tribunal Municipal de Faltas. Si la multa es de una ruta o autopista, va al juzgado provincial que figura en el acta.


## Pasos de descargo

- **Probá con el descargo web:** En las actas que lo admiten, la consulta de Lanús ofrece un descargo web que reemplaza la audiencia. Iniciarlo te hace perder el descuento.
- **Mirá el plazo:** Son 15 días desde que vencen los 30 días de pago voluntario (Decreto 532/09, Anexo I, art. 35). El domicilio y la fecha que valen son los de tu notificación.
- **Juntá las pruebas:** Copia del acta, DNI y licencia. Si ya habías vendido el auto, llevá la denuncia de venta hecha en el Registro del Automotor.
- **Resolución y apelación:** El Tribunal resuelve dentro de los 20 días, prorrogables por otros 20. Si te condena, tenés 5 días para pedir revocatoria o apelar, con los fundamentos en el mismo escrito (Ley 13.927, art. 40).


## Plazos

En Lanús rigen la Ley 13.927 de la Provincia y la Ley nacional 24.449.


## Plazos operativos

- **Plazo para notificarte:** 60 días hábiles desde la infracción para despachar la notificación (Ley 13.927, art. 35, inc. g).
- **Plazo para presentar descargo:** 15 días desde que vencen los 30 días de pago voluntario (Decreto 532/09, Anexo I, art. 35).
- **Prescripción de la infracción:** 2 años para faltas leves y 5 años para faltas graves (Ley nacional 24.449, art. 89).
- **Prescripción de la multa firme:** 5 años para la sanción, sea la falta leve o grave (Ley nacional 24.449, art. 89).


## Rutas, controles y SINAI

Si la infracción fue en una ruta, autopista o semiautopista, la juzga la Provincia aunque la vía cruce Lanús (Ley 13.927, art. 32). El Tribunal de Lanús no figura en InfraccionesBA y las actas provinciales no aparecen en la consulta municipal: para saber si debés algo, revisá las dos. Referencia: [infraccionesba.gba.gob.ar](https://infraccionesba.gba.gob.ar).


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

- Lanús Oeste
- Lanús Este
- Remedios de Escalada
- Gerli
- Monte Chingolo
- Valentín Alsina


## Jurisdicciones cercanas o relacionadas

- [Consultar multas en Avellaneda por patente](https://patente.ar/multas-en-avellaneda)
- [Consultar multas en Lomas de Zamora por patente](https://patente.ar/multas-en-lomas-de-zamora)
- [Consultar multas en Quilmes por patente](https://patente.ar/multas-en-quilmes)
- [Consultar multas en Almirante Brown por patente](https://patente.ar/multas-en-almirante-brown)
- [Consultar multas en Buenos Aires (Provincia) por patente](https://patente.ar/multas-en-buenos-aires)


## Preguntas frecuentes para integradores

### ¿Cómo consultar multas en Lanús por patente?

Entrá a la consulta de Lanús, elegí «Por Dominio» y escribí la patente sin espacios. Pide resolver un captcha, pero no una cuenta. El botón «Infracciones de tránsito» de la web municipal, en cambio, lleva a Lanús Digital y exige usuario.

### ¿Cómo consultar multas en Lanús por DNI?

En la misma consulta, con «Por Documento»: acepta DNI, CUIT y pasaporte, entre otros. Las actas de rutas y autopistas se buscan aparte en InfraccionesBA, también por documento.

### ¿Dónde saco el libre deuda de multas de Lanús?

Se inicia en la Mesa General de Entradas del Centro de Atención Vecinal, Av. Hipólito Yrigoyen 3863, de lunes a viernes de 7:30 a 13:30. Hay que pagar un sellado y volver al mismo box con el comprobante y el DNI. Un resultado vacío en la consulta no reemplaza ese certificado.

## Probar Lanús en Playground

Para validar una consulta de multas en Lanús, crea una cuenta, pedi habilitar la API `infracciones` y abri el Playground con una patente de prueba o un caso propio de integracion.

- [Crear cuenta en patente.ar](https://patente.ar/registro)
- [Pedir habilitacion de la API de multas](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Abrir Playground de APIs vehiculares](https://patente.ar/desarrolladores/api?tab=playground)

El Playground muestra API keys, payloads, idempotencia, estado de procesamiento, webhooks y logs para acelerar el pase a produccion.


## Links

- [Consulta web de multas en Lanús](https://patente.ar/multas-en-lanus)
- [API multas en patente.ar](https://patente.ar/api-multas)
- [Crear cuenta](https://patente.ar/registro)
- [Pedir habilitacion de API](https://patente.ar/contacto?asunto=Habilitar%20API%20infracciones)
- [Playground API](https://patente.ar/desarrolladores/api?tab=playground)
- [Indice de jurisdicciones](https://patente-ar.github.io/api-multas-transito-argentina/jurisdicciones/)
- [OpenAPI](../../openapi/openapi.yaml)
- [Repo GitHub](https://github.com/patente-ar/api-multas-transito-argentina)
