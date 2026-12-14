# DIWEB — Apuntes para el examen a papel (CSS + Bootstrap 4)

Apuntes de estudio enfocados en lo que entra el lunes 14 de diciembre, según el formato contado por la otra clase: 2 ejercicios de posicionar cajitas, 3 tipo test, 1 de viewport, 1 de usar elementos Bootstrap dados y 1 sobre las propiedades de `.offset-md-4`. Estudia esto primero; después haz las dos tandas de práctica.

---

## 1. El viewport (el ejercicio «fumaza»)

El **viewport** es la zona visible de la página en la pantalla. El problema: los navegadores móviles, por defecto, fingen que la pantalla es más ancha de lo que es (unos **980 px**, el llamado *layout viewport*) y encogen la página entera para que quepa. Resultado: tu diseño responsive no se activa y todo se ve diminuto, obligando a hacer zoom con los dedos.

La solución es una línea en el `<head>` que hay que saberse **de memoria, letra a letra**:

```html
<meta name="viewport" content="width=device-width, initial-scale=1">
```

| Parte | Qué hace |
|---|---|
| `name="viewport"` | Dice que esta meta controla el viewport |
| `width=device-width` | El ancho de la página pasa a ser el ancho real del dispositivo |
| `initial-scale=1` | Zoom inicial al 100% al cargar la página |

**Dónde va:** en el `<head>`, de las primeras líneas (justo tras el `<meta charset>`). Es obligatoria en Bootstrap 4: su plantilla base la trae junto al `<!DOCTYPE html>`.

**Qué pasa si falta** (respuesta tipo): el móvil usa su ancho fingido de 980 px, entra el diseño de tablet/escritorio encogido, los breakpoints móviles no saltan y hay que hacer zoom para leer. Sin viewport, el responsive de Bootstrap no funciona en el móvil aunque el código esté bien.

**Vocabulario que puede salir:**

- **Layout viewport:** el lienzo con el que el navegador calcula el diseño (los 980 px fingidos).
- **Visual viewport:** lo que realmente se ve en pantalla. Con `width=device-width`, ambos coinciden con el ancho real.
- **maximum-scale:** zoom máximo permitido.
- **user-scalable=no:** impide hacer zoom (mala práctica de accesibilidad).

---

## 2. La rejilla: cómo se resuelven los ejercicios de cajitas

Bootstrap divide cada fila en **12 columnas** imaginarias. Todo ejercicio de cajitas se resuelve con el mismo método de 4 pasos:

**Paso 1. Escribe siempre la estructura completa:** `.container > .row > .col-*`. Nunca un `.container` dentro de otro, nunca contenido directo en una `.row` que no sea una columna.

**Paso 2. Piensa primero en móvil (mobile-first).** La clase sin breakpoint (`.col-12`, `.col-6`) es la que manda en pantallas pequeñas. Si no pones clase de móvil, la columna ocupa **todo el ancho** hasta que entre el primer breakpoint que hayas puesto.

**Paso 3. Añade breakpoints de menor a mayor.** Cada clase nueva (`.col-md-*`, `.col-lg-*`) sustituye a la anterior **desde su ancho en adelante**, y sigue mandando hasta que entre otra mayor. Una clase `md` sigue activa en `lg` si no pones ninguna `lg`.

**Paso 4. Comprueba la suma en cada tamaño.** En cada breakpoint, columnas + offsets de la fila deben sumar 12 o menos. Si suman más de 12, lo que sobra **salta a la línea siguiente** (no es un error: a veces es justo lo que pide el ejercicio).

| Breakpoint | Desde | Clase | Ancho máx. `.container` |
|---|---|---|---|
| Extra small | 0 px | `.col-` | 100% |
| Small (sm) | 576 px | `.col-sm-` | 540 px |
| Medium (md) | 768 px | `.col-md-` | 720 px |
| Large (lg) | 992 px | `.col-lg-` | 960 px |
| Extra large (xl) | 1200 px | `.col-xl-` | 1140 px |

### Ejemplo resuelto

«3 bloques: en móvil uno debajo de otro; en tablet, dos arriba y el tercero ocupando toda la segunda fila; en escritorio, los tres iguales en una fila»:

```html
<div class="container">
  <div class="row">
    <div class="col-12 col-md-6 col-lg-4">Bloque 1</div>
    <div class="col-12 col-md-6 col-lg-4">Bloque 2</div>
    <div class="col-12 col-md-12 col-lg-4">Bloque 3</div>
  </div>
</div>
```

Comprobación: móvil 12 (cada uno su fila); tablet 6 + 6 = 12 y el tercero 12 en su fila; escritorio 4 + 4 + 4 = 12. Fíjate en el tercero: lleva `col-md-12` porque en tablet tiene que ocupar toda su fila.

### Centrar una caja con offset

Para centrar una columna de N columnas, el hueco de la izquierda es **(12 − N) / 2**:

- Caja de 6 → `offset-3` (3 + 6 + 3 = 12)
- Caja de 4 → `offset-4` (4 + 4 + 4 = 12)
- Caja de 8 → `offset-2` (2 + 8 + 2 = 12)

Y ojo a la trampa: un `offset-md-2` **sigue activo en escritorio** si no lo sustituyes con un `offset-lg-*` o lo anulas con `offset-lg-0`.

> **Error más caro en papel:** olvidar que las clases se heredan hacia arriba. Si en `lg` la caja cambia de tamaño pero el offset sigue siendo el de `md`, ya no está centrada. Revisa siempre cada tamaño por separado: móvil, tablet, escritorio.

---

## 3. Offset: las propiedades que te van a preguntar

Las clases **offset** dejan un hueco vacío a la izquierda de una columna, empujándola a la derecha. Por debajo aplican un **margin-left en porcentaje**, calculado sobre las 12 columnas: cada columna vale 100/12 = **8.333333%**.

| Clase | margin-left | Se aplica desde |
|---|---|---|
| `.offset-1` | 8.333333% | Todas las pantallas |
| `.offset-2` | 16.666667% | Todas las pantallas |
| `.offset-3` | 25% | Todas las pantallas |
| `.offset-4` | 33.333333% | Todas las pantallas |
| `.offset-md-4` | 33.333333% | 768 px (md) |
| `.offset-lg-3` | 25% | 992 px (lg) |
| `.offset-md-0` | 0 | 768 px: anula el offset de móvil |

La respuesta completa a «propiedades de `.offset-md-4`» es: **aplica `margin-left: 33.333333%` (4 columnas de hueco), solo en pantallas de 768 px o más**. En pantallas menores no desplaza nada por sí sola.

### Cómo leer una columna con offsets en un ejercicio

Ejemplo: `class="col-6 offset-2 col-md-4 offset-md-4"`

- **Móvil (400 px):** hueco de 2 + caja de 6 = 8, quedan 4 libres a la derecha.
- **Tablet (800 px):** entran las clases `md`: hueco de 4 + caja de 4 = 8, quedan 4 libres: está centrada.

La regla es siempre la misma: en cada tamaño mandan las clases de ese breakpoint o del mayor que haya entrado.

**Para qué sirve:** centrar sin columnas vacías, empujar una columna a la derecha, o crear diseños asimétricos. Y el truco de anulación: **`offset-md-0`** (o `lg-0`, `xl-0`) pone el margen a 0 desde ese breakpoint, para quitar en pantallas grandes un desplazamiento que sí querías en móvil.

---

## 4. «Usa estos elementos»: las piezas de Bootstrap que debes dominar

En este ejercicio te dan una lista de clases/componentes y tienes que construir algo con ellos (una tarjeta, una tabla, un formulario). Las piezas que más salen:

### 4.1 Tarjetas (`.card`)

```html
<div class="card">
  <img src="foto.jpg" class="card-img-top img-fluid" alt="Foto">
  <div class="card-body">
    <h5 class="card-title">Título</h5>
    <p class="card-text">Texto de la tarjeta.</p>
    <a href="#" class="btn btn-primary">Ver más</a>
  </div>
</div>
```

Estructura fija: **`.card`** envuelve; **`.card-img-top`** la imagen arriba; **`.card-body`** el contenido; dentro, **`.card-title`** y **`.card-text`**. Si la tarjeta va en una rejilla, la columna envuelve a la card, nunca al revés.

### 4.2 Botones (`.btn`)

Clase base **`.btn`** + color:

| Contexto | Sólido | Outline |
|---|---|---|
| Primary (azul) | `.btn-primary` | `.btn-outline-primary` |
| Secondary (gris) | `.btn-secondary` | `.btn-outline-secondary` |
| Success (verde) | `.btn-success` | `.btn-outline-success` |
| Danger (rojo) | `.btn-danger` | `.btn-outline-danger` |
| Warning (amarillo) | `.btn-warning` | `.btn-outline-warning` |

Tamaño: `.btn-lg` / `.btn-sm`. Ancho completo: `.btn-block`. Valen sobre `<button>`, `<a>` e `<input>`.

### 4.3 Tablas (`.table`)

Base obligatoria **`.table`**. Modificadores:

| Clase | Efecto |
|---|---|
| `.table-striped` | Filas con colores alternos (efecto cebra) |
| `.table-bordered` | Bordes completos en tabla y celdas |
| `.table-hover` | Resalta la fila al pasar el cursor |
| `.table-sm` | Compacta: padding de celdas a la mitad |
| `.thead-dark` | Cabecera oscura |
| `.table-success` / `.table-danger` | Filas contextuales (verde / rojo) |
| `.table-responsive{-md}` | Scroll horizontal; va en el **div** que envuelve |

### 4.4 Formularios

| Clase | Uso |
|---|---|
| `.form-group` | Envuelve etiqueta + control y da el espaciado |
| `.form-control` | Va en el `<input>`, `<select>` o `<textarea>` |
| `.form-inline` | Elementos en una fila (desde 576 px) |

### 4.5 Imágenes

| Clase | Efecto |
|---|---|
| `.img-fluid` | Responsive: `max-width: 100%; height: auto` |
| `.img-thumbnail` | Miniatura con borde |
| `.rounded` / `.rounded-circle` | Esquinas redondeadas / círculo |
| `.d-block` + `.mx-auto` | Centra la imagen en horizontal |

### 4.6 Utilidades que combinan con todo

| Utilidad | Qué hace |
|---|---|
| `.justify-content-center` | Centra en horizontal (eje principal) |
| `.align-items-center` | Centra en vertical (eje cruzado) |
| `mt-3` / `px-2` / `py-5` | Espaciado: {m\|p}{lado}-{0..5}; 3 = 1rem, 5 = 3rem |
| `.float-right` / `.float-left` | Flota el elemento (en BS4; `.pull-*` es BS3) |
| `.text-center` | Centra el texto |

**Centrado perfecto** (fila que centra en los dos ejes): `class="row justify-content-center align-items-center"`.

---

## 5. Las 3 tipo test: conceptos que suelen caer

Del material de clase y de las trampas típicas, estos son los conceptos con más probabilidad de salir en las 3 preguntas de test:

**Selectores CSS:** punto = clase (`.clase`), almohadilla = identificador (`#id`), asterisco = universal (todos los elementos). Distractores: `:clase` (pseudoclase) y el nombre pelado (selector de etiqueta).

**Unidades:** relativas = **em** (depende de la fuente) y **%** (depende del contenedor). Absolutas = px, pt, cm. Frases verdaderas de examen: «em es útil para tamaños proporcionales a la fuente» y «el % es útil para diseños fluidos según el contenedor padre».

**Fondos y colores:** `background-color` (color de fondo), `background-image` (imagen de fondo), `color` (texto). Si piden hexadecimal: `#000000` es negro; si no piden formato, RGB, nombre y hexadecimal valen todos («todas son correctas»).

**Bootstrap 3 frente a 4 (los distractores):**

| Bootstrap 3 (falso) | Bootstrap 4 (correcto) |
|---|---|
| `.img-responsive` | `.img-fluid` |
| `.col-xs-6` | `.col-6` |
| `.pull-right` | `.float-right` |
| `.panel` | `.card` |
| Glyphicons | Eliminados |

**Comportamiento de la rejilla:** una columna sin clase de móvil (solo `col-md-6`) ocupa **todo el ancho** en móvil hasta que entra su breakpoint. Si la suma pasa de 12, lo que sobra **salta a la línea siguiente**. `.col` sin número reparte el espacio a partes iguales.

**Tablas:** `.table-striped` = filas con colores alternos (no bordes); la clase responsive es `.table-responsive` y va en el div contenedor.

> En las de test, lee si la pregunta pide un formato o un comportamiento concreto («en hexadecimal», «en un móvil de 500 px»): ahí está la trampa, no en el concepto.

---

## 6. Checklist de la víspera

Antes de dormir, deberías poder hacer sin mirar:

1. Escribir la línea del viewport y explicar sus dos partes y qué pasa si falta.
2. Decir el margin-left exacto de `.offset-md-4` y desde qué ancho se aplica.
3. Montar una rejilla de 3 cajas con diseños distintos en móvil, tablet y escritorio, comprobando las sumas.
4. Centrar una caja de 6 columnas en escritorio sabiendo qué offset necesita y por qué el de md no basta.
5. Escribir una tarjeta completa y una tabla responsive sin dudar de las clases.
6. Distinguir de un vistazo las clases de Bootstrap 3 que ya no existen.
7. Responder las 12 preguntas de clase sin fallar ninguna.

Si algo de la lista te falla, vuelve a ese bloque de estos apuntes y luego repite el ejercicio correspondiente de las tandas de práctica.
