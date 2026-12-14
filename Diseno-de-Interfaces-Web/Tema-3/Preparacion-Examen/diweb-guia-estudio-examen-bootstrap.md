# DIWEB — Guía de estudio del examen Bootstrap/CSS

> Guía enfocada en lo que ya sabemos que cayó en los modelos A y B contados por compañeros. No es el examen oficial de Navarro: si en clase dijo otra cosa, manda lo suyo.
>
> Objetivo: que no memorices bloques sueltos, sino que entiendas qué hace cada clase y puedas resolver variantes.

## 0. Qué tienes que saber hacer

Al terminar esta guía deberías poder hacer estas cinco cosas sin mirar:

1. **Ver cajitas y escribir el código** que las coloca así.
2. **Ver código y dibujar las cajitas** que produce.
3. **Convertir porcentajes a columnas** `col-md-*` y al revés.
4. **Convertir un offset a CSS** y explicar qué hueco deja.
5. **Responder las sueltas**: viewport, unidades, `background-image`, `em` y selector `+`.

La idea central de Bootstrap aquí es simple: una fila se divide en **12 columnas**. Casi todo consiste en decidir cuántas columnas ocupa cada caja, cuánto hueco se deja y dónde se reparte el espacio libre.

## 1. Anatomía de un bloque Bootstrap

Casi todos los ejercicios siguen esta estructura:

```html
<div class="container">
  <div class="row">
    <div class="col">Caja 1</div>
    <div class="col">Caja 2</div>
  </div>
</div>
```

### Qué hace cada línea

- **`<div class="container">`**: crea el contenedor principal. Bootstrap le da un ancho máximo y márgenes laterales para que el contenido no pegue a los bordes.
- **`<div class="row">`**: crea una fila. Dentro de una fila es donde viven las columnas.
- **`<div class="col">`**: crea una columna. Si hay varias `col`, se reparten el ancho disponible a partes iguales.
- **`</div>`**: cierra la caja abierta. En el examen, cerrar bien los `div` evita perder puntos tontos.

### Regla de lectura

Cuando veas un bloque, léelo de fuera hacia dentro:

1. ¿Hay `container`? Es el marco.
2. ¿Hay `row`? Es la fila.
3. ¿Qué clases lleva la `row`? Suelen decir cómo se alinean o reparten las cajas.
4. ¿Qué clases lleva cada columna? Dicen cuánto ocupa y si empuja a las demás.

## 2. Pregunta grande A1: tres columnas pegadas abajo

### Lo que te ponen

Tres columnas iguales alineadas abajo, con el texto “One of three columns”.

![Tres columnas iguales alineadas abajo](Ejercicio1.jpeg)

### Código

```html
<div class="container text-center">
  <div class="row align-items-end">
    <div class="col">
      One of three columns
    </div>
    <div class="col">
      One of three columns
    </div>
    <div class="col">
      One of three columns
    </div>
  </div>
</div>
```

### Bloque por bloque

#### `container text-center`

```html
<div class="container text-center">
```

- `container`: marco principal.
- `text-center`: centra el texto dentro del contenedor. Por eso “One of three columns” aparece centrado en cada columna.

#### `row align-items-end`

```html
<div class="row align-items-end">
```

- `row`: fila que contiene las tres columnas.
- `align-items-end`: alinea las columnas **abajo** dentro de la fila.

Esta es la clase clave. La imagen no pide columnas normales sin más; pide columnas pegadas a la parte inferior.

#### Tres `col`

```html
<div class="col">One of three columns</div>
```

- Cada `col` es una columna automática.
- Como hay tres, cada una ocupa un tercio del ancho.
- No hace falta escribir `col-4`, aunque también serían 4 de 12 columnas. En el ejemplo contado se usa `col`.

### Variantes que debes entender

- Columnas arriba: `align-items-start`.
- Columnas centradas verticalmente: `align-items-center`.
- Columnas abajo: `align-items-end`.

**Frase para recordarlo:** `align-items-*` decide la posición vertical de las cajas dentro de la fila.

### Error típico

No escribas `col-md-end`. Eso salió en una transcripción del grupo, pero no es la clase de este ejercicio. La clase correcta va en la fila: `row align-items-end`.

## 3. Pregunta grande A2/B: dibujar código con `col-auto`

### Código que te ponen

```html
<div class="row">
  <div class="col-auto me-auto">.col-auto .me-auto</div>
  <div class="col-auto">.col-auto</div>
</div>
```

### Dibujo

![Una caja a la izquierda y otra a la derecha](Ejercicio2.jpeg)

La primera caja queda a la izquierda, la segunda a la derecha y el hueco libre queda en medio.

### Bloque por bloque

#### `col-auto`

```html
<div class="col-auto">...</div>
```

- La columna ocupa solo el ancho que necesita su contenido.
- No ocupa una fracción fija como `col-md-6`.
- Si el texto es corto, la caja es estrecha; si el texto es largo, la caja crece.

#### `me-auto`

```html
<div class="col-auto me-auto">...</div>
```

- `me-auto` significa margen derecho automático: `margin-right: auto`.
- Ese margen se queda con el espacio libre que hay a la derecha de la primera caja.
- Al quedarse con el hueco, empuja la segunda caja al extremo derecho.

### Cómo dibujarlo en el examen

1. Dibuja una fila ancha.
2. Pon la primera caja pegada a la izquierda, con ancho justo para su texto.
3. Pon la segunda caja pegada a la derecha.
4. Deja el hueco grande en medio.
5. Si te piden explicar, escribe: “`col-auto` ajusta al contenido y `me-auto` empuja la siguiente caja a la derecha”.

### `me-auto` frente a `ms-auto`

- **`me-auto`**: margen automático a la derecha. Empuja lo siguiente hacia la derecha.
- **`ms-auto`**: margen automático a la izquierda. Empuja la propia caja hacia la derecha.

Ejemplo con `ms-auto`:

```html
<div class="row">
  <div class="col-auto">Izquierda</div>
  <div class="col-auto ms-auto">Derecha</div>
</div>
```

El resultado visual también es izquierda-hueco-derecha, pero el empuje viene de la segunda caja.

**Frase para recordarlo:** el margen `auto` se come el hueco; la caja que está al otro lado del hueco acaba desplazada.

## 4. Modelo B: porcentajes a clases `col-md-*`

### Lo que te ponen

Te dan cajas A, B, C y D, cada una con un porcentaje de ancho, y tienes que escribir el código usando `col-md-*`.

### La conversión

Bootstrap divide la fila en 12 columnas. Por tanto:

\[
\text{columnas} = \text{porcentaje} \times 12 / 100
\]

Y al revés:

\[
\text{porcentaje} = \text{columnas} / 12 \times 100
\]

### Tabla que tienes que dominar

| Porcentaje | Columnas | Clase |
|---:|---:|---|
| 8.33333333% | 1 | `col-md-1` |
| 16.66666667% | 2 | `col-md-2` |
| 25% | 3 | `col-md-3` |
| 33.33333333% | 4 | `col-md-4` |
| 41.66666667% | 5 | `col-md-5` |
| 50% | 6 | `col-md-6` |
| 58.33333333% | 7 | `col-md-7` |
| 66.66666667% | 8 | `col-md-8` |
| 75% | 9 | `col-md-9` |
| 83.33333333% | 10 | `col-md-10` |
| 91.66666667% | 11 | `col-md-11` |
| 100% | 12 | `col-md-12` |

### Ejemplo completo

Si te dan A = 50%, B = 25%, C = 16.66666667% y D = 8.33333333%:

- A: 50% → 6 columnas → `col-md-6`.
- B: 25% → 3 columnas → `col-md-3`.
- C: 16.66666667% → 2 columnas → `col-md-2`.
- D: 8.33333333% → 1 columna → `col-md-1`.

Código:

```html
<div class="row">
  <div class="col-md-6">A</div>
  <div class="col-md-3">B</div>
  <div class="col-md-2">C</div>
  <div class="col-md-1">D</div>
</div>
```

### Comprobación obligatoria

Antes de entregar, suma:

- Porcentajes: 50 + 25 + 16.66666667 + 8.33333333 = 100%.
- Columnas: 6 + 3 + 2 + 1 = 12.

Si no suma 100% o no suma 12, algo está mal o falta un hueco/offset.

### Qué significa `md`

En `col-md-6`, el `md` indica el breakpoint mediano. En pantallas `md` o mayores, la caja ocupa 6 de 12 columnas. En pantallas más pequeñas, lo normal es que las cajas se apilen ocupando todo el ancho.

## 5. Offset: dejar hueco a la izquierda

### Qué es

Un offset desplaza una columna hacia la derecha dejando columnas vacías a su izquierda.

Ejemplo:

```html
<div class="row">
  <div class="col-md-6 offset-md-3">Caja centrada</div>
</div>
```

Lectura:

- La caja ocupa 6 columnas.
- Antes de la caja hay 3 columnas de hueco.
- Después quedan otras 3 columnas libres.
- Resultado: la caja queda centrada.

### Clase a CSS

Pregunta contada: te dan `offset-md-3` y te piden su código.

Respuesta:

```css
margin-left: 25%;
```

Porque 3 columnas de 12 son el 25%.

Tabla útil:

| Clase | CSS |
|---|---|
| `offset-md-1` | `margin-left: 8.33333333%` |
| `offset-md-2` | `margin-left: 16.66666667%` |
| `offset-md-3` | `margin-left: 25%` |
| `offset-md-4` | `margin-left: 33.33333333%` |
| `offset-md-6` | `margin-left: 50%` |
| `ms-auto` | `margin-left: auto !important` |

### Cómo calcularlo

\[
\text{margin-left} = \text{offset} / 12 \times 100
\]

Ejemplos:

- `offset-md-3`: 3 / 12 × 100 = 25%.
- `offset-md-4`: 4 / 12 × 100 = 33.33333333%.
- `offset-md-6`: 6 / 12 × 100 = 50%.

### Diferencia entre offset y `ms-auto`

- **Offset**: hueco fijo medido en columnas. Ejemplo: `offset-md-3` deja 3 columnas.
- **`ms-auto`**: hueco automático. Se queda con todo el espacio libre de la izquierda.

## 6. Viewport: la meta que hay que escribir

### Código completo

```html
<meta name="viewport" content="width=device-width, initial-scale=1">
```

### Parte por parte

- **`<meta ...>`**: etiqueta de información para el navegador; va en el `<head>`.
- **`name="viewport"`**: dice que esta meta controla la ventana de visualización.
- **`content="..."`**: contiene las instrucciones.
- **`width=device-width`**: el ancho de la página debe coincidir con el ancho del dispositivo.
- **`initial-scale=1`**: la escala inicial es 1, sin zoom inicial.

### Para qué sirve

Sin viewport, el móvil puede renderizar la página como si fuera una pantalla grande y luego encogerla. Con viewport, el diseño responsive de Bootstrap puede adaptarse al ancho real del móvil.

### Errores típicos

- Escribirlo como CSS con dos puntos: mal.
- Olvidar la coma entre `width=device-width` e `initial-scale=1`: mal.
- Poner `initial-scale=1.0` no debería ser problema, pero la forma contada es `initial-scale=1`.

Forma correcta para memorizar:

```html
<meta name="viewport" content="width=device-width, initial-scale=1">
```

## 7. CSS suelto que cayó

### 7.1. Unidades relativas

Pregunta contada:

> Indica cuáles son unidades relativas: `pt`, `em`, `px`, `cm`, `%`.

Respuesta: **`em` y `%`**.

Explicación:

- **`em`**: depende del tamaño de fuente.
- **`%`**: depende de un valor de referencia, normalmente el contenedor.
- **`pt`, `px`, `cm`**: en esta pregunta se tratan como absolutas.

### 7.2. Unidad `em`

Pregunta contada:

> La unidad `em` es especialmente útil para establecer tamaños proporcionales al tamaño de fuente.

Respuesta: **verdadero**.

Ejemplo mental:

- Si la fuente base es 16px, `1em` = 16px.
- `2em` = 32px.
- `0.5em` = 8px.

La gracia de `em` es que si cambia la fuente, el tamaño escala con ella.

### 7.3. Imagen de fondo

Pregunta contada:

> ¿Qué propiedad se emplea para indicar la imagen de fondo de un elemento?

Respuesta: **`background-image`**.

Ejemplo:

```css
.caja {
  background-image: url("fondo.jpg");
}
```

No es `image` ni `background-img`.

### 7.4. Selector `sel1 + sel2`

Significado: selecciona el `sel2` que está **inmediatamente después** de un `sel1`, siendo ambos hermanos.

Ejemplo:

```css
h1 + p {
  color: red;
}
```

HTML:

```html
<h1>Título</h1>
<p>Este párrafo se pone rojo.</p>
<p>Este no, porque ya no va justo después del h1.</p>
```

**Frase para recordarlo:** el `+` es “el siguiente pegado”, no “todos los siguientes”.

## 8. Método para resolver cualquier ejercicio de cajitas

Usa siempre este orden:

1. **Cuenta las cajas.** ¿Cuántas hay?
2. **Mira el ancho.** ¿Iguales, fijas por columnas, ajustadas al contenido o por porcentaje?
3. **Mira la posición vertical.** ¿Arriba, centro o abajo? Piensa en `align-items-*`.
4. **Mira el hueco horizontal.** ¿Está en medio, a la izquierda o repartido? Piensa en `me-auto`, `ms-auto` u offset.
5. **Suma columnas.** Si usas `col-md-*`, deben sumar 12 salvo que haya hueco intencionado.
6. **Escribe el esqueleto.** `container` si toca, `row`, columnas y cierres.
7. **Relee como navegador.** Imagina qué dibujaría tu código y compáralo con el enunciado.

## 9. Trampas y confusiones

- **`align-items-end` va en la fila**, no en cada columna.
- **`col-auto` no es `col-md-auto`** en el código contado; son clases distintas.
- **`me-auto` y `ms-auto` son dos clases separadas** cuando van junto a `col-auto`: `class="col-auto me-auto"`.
- **Offset no cambia el ancho de la caja**; solo deja hueco a la izquierda.
- **Porcentajes y columnas deben cuadrar**: 100% = 12 columnas.
- **La meta viewport usa `=` y coma**, no sintaxis CSS.
- **`sel1 + sel2` no selecciona todos los `sel2`**, solo el inmediatamente siguiente.

## 10. Práctica guiada

Hazla a papel. Primero intenta sin mirar las soluciones.

### Ejercicio 1

Escribe el código de tres columnas iguales pegadas abajo, con texto centrado.

### Ejercicio 2

Dibuja el resultado:

```html
<div class="row">
  <div class="col-auto me-auto">A</div>
  <div class="col-auto">B</div>
</div>
```

### Ejercicio 3

Escribe el código para A = 33.33333333%, B = 33.33333333% y C = 33.33333333% usando `col-md-*`.

### Ejercicio 4

Escribe el CSS de `offset-md-3` y de `offset-md-4`.

### Ejercicio 5

Escribe la meta viewport completa.

### Ejercicio 6

Marca las unidades relativas: `pt`, `em`, `px`, `cm`, `%`.

### Ejercicio 7

Explica qué selecciona `h2 + p`.

## 11. Soluciones de la práctica

### Solución 1

```html
<div class="container text-center">
  <div class="row align-items-end">
    <div class="col">One of three columns</div>
    <div class="col">One of three columns</div>
    <div class="col">One of three columns</div>
  </div>
</div>
```

### Solución 2

A queda a la izquierda, B a la derecha y el hueco libre queda en medio. `col-auto` ajusta cada caja a su contenido y `me-auto` empuja B a la derecha.

### Solución 3

Cada caja ocupa 4 columnas, porque 33.33333333% de 12 es 4.

```html
<div class="row">
  <div class="col-md-4">A</div>
  <div class="col-md-4">B</div>
  <div class="col-md-4">C</div>
</div>
```

### Solución 4

```css
/* offset-md-3 */
margin-left: 25%;

/* offset-md-4 */
margin-left: 33.33333333%;
```

### Solución 5

```html
<meta name="viewport" content="width=device-width, initial-scale=1">
```

### Solución 6

Relativas: `em` y `%`.

### Solución 7

Selecciona el primer `p` que va inmediatamente después de un `h2`, si ambos son hermanos.

## 12. Checklist de víspera

- Puedo escribir las tres columnas de abajo sin mirar.
- Puedo dibujar `col-auto me-auto` + `col-auto` y explicar el hueco.
- Sé convertir 25%, 33.33%, 50%, 66.67% y 75% a columnas.
- Sé calcular cualquier `offset-md-n`.
- Sé escribir la meta viewport de memoria.
- Sé que las relativas de la pregunta son `em` y `%`.
- Sé que la imagen de fondo es `background-image`.
- Sé explicar `sel1 + sel2` con “inmediatamente después” y “hermanos”.
- Antes de entregar, sumo columnas y cierro todos los `div`.
