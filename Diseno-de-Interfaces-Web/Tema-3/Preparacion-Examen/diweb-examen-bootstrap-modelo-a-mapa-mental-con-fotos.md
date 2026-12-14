# DIWEB — Examen Bootstrap/CSS: mapa mental del modelo A

> Reconstruido el 12/12/2026 a partir de los mensajes e imágenes de compañeros que compartió Miguel. Es el **modelo A contado por la otra clase**, no el examen oficial de Navarro. Si Navarro dijo otra cosa en clase, manda lo suyo.
>
> Dato importante: clases como `me-auto` y `ms-auto` apuntan a **Bootstrap 5**.

## 0. Mapa mental general

```mermaid
mindmap
  root((Examen Bootstrap/CSS))
    Preguntas grandes: 4 puntos
      P1 imagen → código
        container text-center
        row align-items-end
        3 col iguales abajo
      P2 código → dibujo
        col-auto
        me-auto empuja a la derecha
        cajas en los extremos
    Preguntas sueltas: 0,8-1 punto
      offset
        offset-md-3 = margin-left 25%
        offset-md-4 = margin-left 33.33333333%
        ms-auto = margin-left auto !important
      CSS básico
        unidades relativas: em y %
        background-image
        em proporcional a la fuente
      Viewport
        meta viewport
        width=device-width
        initial-scale=1
      Selectores
        sel1 + sel2
        hermano inmediatamente siguiente
    Rejilla
      12 columnas
      col-md-6 + col-md-2 + col-md-4 = 12
      bajo md se apilan
```

## 1. Pregunta 1 — De la imagen al código

### Lo que te ponen

Una zona alta vacía y, pegadas abajo, tres columnas iguales con el texto **“One of three columns”**.

![Pregunta 1: tres columnas iguales alineadas abajo](Ejercicio1.jpeg)

### Código que hay que escribir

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

### Cómo leerlo

- **`container`**: contenedor principal de Bootstrap.
- **`text-center`**: centra el texto.
- **`row`**: fila de la rejilla.
- **`align-items-end`**: alinea las columnas **abajo** dentro de la fila. Esta es la clase clave de la imagen.
- **`col`**: columna automática. Como hay tres `col`, se reparten el ancho a partes iguales.

### Trampa de transcripción

En el grupo apareció algo parecido a `col-md-end`, pero eso no es la clase de la solución. La clase correcta aquí es:

```html
<div class="row align-items-end">
```

**Idea para recordarlo:** si las cajitas están pegadas abajo, piensa en `align-items-end`; si estuvieran arriba, `align-items-start`; si estuvieran centradas verticalmente, `align-items-center`.

## 2. Pregunta 2 — Del código al dibujo

### Código que te ponen

```html
<div class="row">
  <div class="col-auto me-auto">.col-auto .me-auto</div>
  <div class="col-auto">.col-auto</div>
</div>
```

### Dibujo que hay que hacer

![Pregunta 2: una caja a la izquierda y otra a la derecha](Ejercicio2.jpeg)

La primera caja queda a la izquierda, la segunda a la derecha y el hueco libre queda en medio.

### Cómo leerlo

- **`col-auto`**: la columna ocupa solo el ancho que necesita su contenido.
- **`me-auto`**: aplica `margin-right: auto`. Ese margen automático se queda con el espacio libre de la derecha y empuja la siguiente caja al extremo derecho.
- Resultado visual: **izquierda — hueco grande — derecha**.

### Trampa de transcripción

En el grupo apareció algo parecido a `col-md-auto col-md-me-auto`, pero en la captura del código las clases son:

```html
<div class="col-auto me-auto">.col-auto .me-auto</div>
```

Son dos clases separadas: `col-auto` y `me-auto`.

**Idea para recordarlo:** `me-auto` empuja lo siguiente hacia la derecha; `ms-auto` empuja la propia caja hacia la derecha porque pone el margen automático a la izquierda.

## 3. Preguntas sueltas

Según los mensajes, la mayoría valen entre **0,8 y 1 punto**. Las dos primeras preguntas suman **4 puntos** en total.

### 3.1. Offset: clase → CSS

Pregunta contada: te dan **`offset-md-3`** y te piden su código de Bootstrap.

Respuesta:

```css
margin-left: 25%;
```

Tabla transcrita de la imagen:

| Clase | CSS |
|---|---|
| `offset-md-4` | `margin-left: 33.33333333%` |
| `offset-md-3` | `margin-left: 25%` |
| `ms-auto` | `margin-left: auto !important` |

**Cómo calcularlo:** Bootstrap divide la fila en 12 columnas.

- `offset-md-3` desplaza 3 columnas: \(3 / 12 = 0,25 = 25\%\).
- `offset-md-4` desplaza 4 columnas: \(4 / 12 = 0,3333333333 = 33.33333333\%\).
- El `md` indica que el desplazamiento se aplica desde el breakpoint mediano en adelante.

### 3.2. Unidades relativas

Pregunta transcrita:

> Indica cuáles de las siguientes son unidades relativas (dependen de la resolución de cada pantalla):
>
> - `pt`
> - `em` ✅
> - `px`
> - `cm`
> - `%` ✅

Respuesta: **`em` y `%`**.

**Idea para recordarlo:** en esta pregunta, `pt`, `px` y `cm` se tratan como unidades absolutas; `em` depende del tamaño de fuente y `%` depende del contenedor o del valor de referencia.

### 3.3. Imagen de fondo

Pregunta transcrita:

> ¿Qué propiedad se emplea para indicar la imagen de fondo de un elemento?
>
> - `background-image` ✅
> - `image`
> - `background-img`

Respuesta: **`background-image`**.

Ejemplo:

```css
.caja {
  background-image: url("fondo.jpg");
}
```

### 3.4. Unidad `em`

Pregunta transcrita:

> La unidad `em` es especialmente útil para establecer tamaños proporcionales al tamaño de fuente.
>
> - Verdadero ✅
> - Falso

Respuesta: **verdadero**.

**Idea para recordarlo:** `1em` equivale al tamaño de fuente de referencia; `2em` es el doble y `0.5em` es la mitad.

### 3.5. Viewport

En el grupo contaron que hay un ejercicio de viewport con un recuadro que empieza con la etiqueta `meta`. También apareció esta pista:

> `initial-scale: 1, width:device-width`

La línea completa que hay que saber escribir es:

```html
<meta name="viewport" content="width=device-width, initial-scale=1">
```

**Cómo leerla:**

- `name="viewport"`: le dice al navegador que esta meta controla la ventana de visualización.
- `width=device-width`: el ancho de la página debe coincidir con el ancho del dispositivo.
- `initial-scale=1`: la escala inicial es 1, sin zoom inicial.

**Trampa:** dentro de `content` se escribe con `=` y comas, no como CSS con dos puntos:

```html
content="width=device-width, initial-scale=1"
```

### 3.6. Selector `sel1 + sel2`

En el grupo apareció:

> Modelo A: `Sel1 + sel2`

Significado: selecciona el elemento `sel2` que está **inmediatamente después** de un `sel1`, siempre que ambos sean hermanos, es decir, estén dentro del mismo padre.

Ejemplo:

```css
h1 + p {
  color: red;
}
```

Eso afecta solo al primer `p` que va justo después de un `h1`, no a todos los párrafos posteriores.

**Idea para recordarlo:** el `+` es “el siguiente pegado”, no “todos los siguientes”.

## 4. Rejilla: columnas que suman 12

En el grupo apareció una pista parecida a:

> código que él te da de `col-md-6 2 4` o algo así

La interpretación más probable es una fila con columnas de **6, 2 y 4**, porque:

\[
6 + 2 + 4 = 12
\]

Ejemplo:

```html
<div class="row">
  <div class="col-md-6">6</div>
  <div class="col-md-2">2</div>
  <div class="col-md-4">4</div>
</div>
```

**Cómo leerlo:**

- En pantallas `md` o mayores, ocupan 6/12, 2/12 y 4/12 del ancho.
- En pantallas menores que `md`, lo normal es que se apilen ocupando todo el ancho.

**Regla de oro:** antes de dibujar o escribir una fila, suma los números de las columnas. Si suman 12, encajan en una sola fila en ese breakpoint.

## 5. Resumen de bolsillo

- Tres columnas iguales abajo: `container text-center` + `row align-items-end` + 3 × `col`.
- Cajas en extremos: `col-auto me-auto` + `col-auto`.
- `offset-md-3` = `margin-left: 25%`.
- `offset-md-4` = `margin-left: 33.33333333%`.
- `ms-auto` = `margin-left: auto !important`.
- Unidades relativas de la pregunta: `em` y `%`.
- Imagen de fondo: `background-image`.
- `em` proporcional a la fuente: verdadero.
- Viewport: `<meta name="viewport" content="width=device-width, initial-scale=1">`.
- `sel1 + sel2`: hermano inmediatamente siguiente.
- Columnas `6 + 2 + 4 = 12`.
- Modelo B: dibujar `col-auto`, escribir la meta, offset y convertir % de cajas A/B/C/D a `col-md-*`.

## 6. Modelo B contado por un compañero

Mensaje reenviado por Miguel el 12/12/2026:

> Yo hice el B y lo que me acuerdo es que preguntó que dibujáramos como se vería el código `col-auto`, un recuadro de escribir código del `<meta`. También lo del offset, te daba también las instrucciones del `col-md` con los % y tenías que hacer el código y te decía A, B, C, D cada uno con su % que quería para los cuadros.

### Lo que se repite del modelo A

- **Dibujar código con `col-auto`**: hay que saber que `col-auto` ocupa el ancho del contenido y que `me-auto`/`ms-auto` reparten el hueco libre.
- **Escribir la meta viewport**:

```html
<meta name="viewport" content="width=device-width, initial-scale=1">
```

- **Offset**: convertir entre clase y porcentaje. Ejemplo: `offset-md-3` = `margin-left: 25%`.

### Lo nuevo: porcentajes → clases `col-md-*`

La pista clave es que te dan cajas **A, B, C y D**, cada una con el porcentaje de ancho que debe ocupar, y tienes que escribir el código con clases `col-md-*`.

Conversión que hay que saberse:

| Porcentaje | Columnas de 12 | Clase |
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

**Fórmula:** columnas = porcentaje × 12 / 100. Ejemplo: 25% × 12 / 100 = 3 columnas → `col-md-3`.

Ejemplo inventado solo para practicar el formato, no es el enunciado real: si A = 50%, B = 25%, C = 16.66666667% y D = 8.33333333%, el código sería:

```html
<div class="row">
  <div class="col-md-6">A</div>
  <div class="col-md-3">B</div>
  <div class="col-md-2">C</div>
  <div class="col-md-1">D</div>
</div>
```

Comprobación: 6 + 3 + 2 + 1 = 12 columnas y 50 + 25 + 16.66666667 + 8.33333333 = 100%.

### Variantes razonables para practicar

No constan en los mensajes; sirven para no depender solo de memorizar los modelos A y B.

- Cambiar `align-items-end` por `align-items-start` o `align-items-center`.
- Usar `justify-content-between`, `justify-content-center` o `justify-content-end` para repartir cajas en horizontal.
- Cambiar `me-auto` por `ms-auto` y explicar hacia dónde empuja cada una.
- Pedir otro offset: `offset-md-1`, `offset-md-2`, `offset-md-6`, etc.
- Convertir porcentajes a `col-md-*` y al revés, comprobando que suman 100% y 12 columnas.
- Preguntar por selectores parecidos: descendiente (`sel1 sel2`), hijo directo (`sel1 > sel2`) o hermano general (`sel1 ~ sel2`).
- Repetir CSS básico: unidades, fondos, colores, selectores y viewport.

## 7. Autoexamen rápido

Hazlo a papel, sin mirar las soluciones de arriba.

1. Dibuja tres columnas iguales pegadas abajo y escribe su código.
2. Dibuja el resultado de `col-auto me-auto` seguido de `col-auto`.
3. Escribe el CSS de `offset-md-3`, `offset-md-4` y `ms-auto`.
4. Marca las unidades relativas entre `pt`, `em`, `px`, `cm` y `%`.
5. Escribe la propiedad para poner una imagen de fondo.
6. Di si es verdadero o falso: “`em` sirve para tamaños proporcionales al tamaño de fuente”.
7. Escribe la meta viewport completa.
8. Explica qué selecciona `h1 + p`.
9. Dibuja una fila `col-md-6`, `col-md-2`, `col-md-4` en pantalla grande y en móvil.
10. Escribe el código para A = 50%, B = 25%, C = 16.66666667% y D = 8.33333333% usando `col-md-*`.

## 8. Checklist antes de entregar

- ¿He cerrado todos los `div`?
- ¿La fila está dentro de un `container` cuando toca?
- ¿He usado `align-items-end` si las cajas van abajo?
- ¿He distinguido `me-auto` de `ms-auto`?
- ¿Los números de columna suman 12?
- ¿El offset está calculado como `n / 12 × 100`?
- ¿La meta viewport lleva `width=device-width, initial-scale=1` con `=` y coma?
- ¿En `sel1 + sel2` he dicho “inmediatamente después” y “hermanos”?
