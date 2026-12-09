# CSS + Bootstrap 4 — Guía de estudio

Material de repaso construido a partir de la cheatlist de Bootstrap 4 (4 páginas, temario Eniun) y de las preguntas tipo test de CSS compartidas en clase.

---

## Bloque 1 — CSS: lo que entra seguro

### 1.1 Selectores (pregunta fija de test)

| Selector | Cómo se escribe | Para qué sirve |
|---|---|---|
| De tipo / etiqueta | `p { ... }` | A todos los elementos de esa etiqueta |
| De clase | `.clase { ... }` | A todos los elementos con `class="clase"` (reutilizable) |
| De identificador | `#identificador { ... }` | A UN solo elemento con `id="identificador"` (único) |
| Universal | `* { ... }` | A **todos** los elementos de la página |

Memoriza los tres símbolos: **punto = clase**, **almohadilla (#) = identificador**, **asterisco (\*) = universal**. Los distractores típicos son `:clase` (eso es una pseudoclase) o escribir el nombre sin símbolo (eso es selector de etiqueta).

```css
#cabecera { color: black; }   /* identificador */
.aviso    { color: brown; }   /* clase */
*         { margin: 0; }      /* universal: todos los elementos */
```

### 1.2 Unidades: relativas frente a absolutas

| Unidad | Tipo | De qué depende |
|---|---|---|
| `em` | Relativa | Del tamaño de fuente del elemento padre |
| `%` | Relativa | Del tamaño del contenedor padre |
| `px` | Absoluta | Píxel de pantalla (no escala con la fuente) |
| `pt` | Absoluta | Puntos (impresión) |
| `cm` | Absoluta | Centímetros |

Dos frases que salen tal cual en el test: **«em es especialmente útil para establecer tamaños proporcionales al tamaño de fuente» (verdadero)** y **«el % es útil para diseños fluidos y responsivos según la relación con el contenedor padre» (verdadero)**. Si te preguntan cuáles son relativas entre pt, em, px, cm y %, la respuesta es **em y %**.

### 1.3 Fondos y colores

| Propiedad | Qué hace |
|---|---|
| `background-color` | Color de fondo del elemento |
| `background-image` | Imagen de fondo (con `url(...)`) |
| `color` | Color del texto |

Distractores típicos: `back-color`, `bg-color`, `image`, `background-img` — ninguna existe. Las buenas siempre llevan el guion completo: **background-color** y **background-image**.

### 1.4 Formatos de color (los tres valen)

| Formato | Negro | Verde puro |
|---|---|---|
| Hexadecimal | `#000000` | `#00FF00` |
| RGB | `rgb(0,0,0)` | `rgb(0,255,0)` |
| Nombre | `black` | `green` |

Ojo con la trampa: si la pregunta pide «el valor en hexadecimal del negro», la respuesta es **#000000**; `rgb(0,0,0)` y `black` también son negro, pero no son el formato hexadecimal. Y al revés: si pregunta «para fondo verde se emplea…», las tres formas son correctas a la vez (**«todas son correctas»**). Lee siempre si pide un formato concreto.

---

## Bloque 2 — Bootstrap 4: estructura y rejilla

### 2.1 Contenedores

| Clase | Comportamiento |
|---|---|
| `.container` | Ancho máximo fijo según el breakpoint; centrado con márgenes automáticos |
| `.container-fluid` | Ocupa el 100% del ancho disponible siempre |

> **REGLA DE ORO (pregunta de examen):** la jerarquía es `.container > .row > .col-*`. Nunca pongas un `.container` dentro de otro, ni contenido directo en una `.row` que no sea una columna.

### 2.2 Breakpoints y anchos del contenedor

| Breakpoint | Clase | Pantalla | Ancho máx. `.container` |
|---|---|---|---|
| Extra small (xs) | `.col-` | < 576 px | 100% |
| Small (sm) | `.col-sm-` | >= 576 px | 540 px |
| Medium (md) | `.col-md-` | >= 768 px | 720 px |
| Large (lg) | `.col-lg-` | >= 992 px | 960 px |
| Extra large (xl) | `.col-xl-` | >= 1200 px | 1140 px |

Truco para memorizar: **576 – 768 – 992 – 1200**, y los anchos del contenedor **540 – 720 – 960 – 1140**. En Bootstrap 4 **ya no existe `.col-xs-*`**: el extra small es simplemente **`.col-`** (trampa clásica frente a Bootstrap 3).

### 2.3 Reglas prácticas de la rejilla

- **Regla de la suma 12:** si las columnas de una fila suman más de 12, el bloque que sobra salta automáticamente a la línea siguiente.
- **`.col` sin número:** todas las columnas se reparten el espacio disponible a partes iguales.
- **Desplazamiento (offset):** `.offset-md-3` añade un margen izquierdo de 3 columnas en pantallas md o mayores.
- **Diseño por dispositivo:** se combinan clases; la más pequeña manda hasta que entra la siguiente.

```html
<!-- 12 cols en móvil, 6 en tablet, 4 en escritorio -->
<div class="container">
  <div class="row">
    <div class="col-12 col-md-6 col-lg-4">Columna 1</div>
    <div class="col-12 col-md-6 col-lg-4">Columna 2</div>
    <div class="col-12 col-md-12 col-lg-4">Columna 3</div>
  </div>
</div>
```

---

## Bloque 3 — Bootstrap 4: tablas e imágenes

### 3.1 Tablas

La clase base obligatoria es **`.table`**. Sin ella, los modificadores no hacen nada.

| Clase | Efecto |
|---|---|
| `.table-striped` | Filas con colores alternos (efecto cebra) |
| `.table-bordered` | Bordes completos en tabla y celdas |
| `.table-hover` | Resalta la fila al pasar el cursor |
| `.table-sm` | Compacta: padding de celdas a la mitad |
| `.table-dark` / `.table-light` | Tema oscuro / claro para toda la tabla |
| `.thead-dark` / `.thead-light` | Tema solo para la cabecera `<thead>` |
| `.table-responsive{-sm\|-md\|-lg\|-xl}` | En el DIV que envuelve: scroll horizontal bajo el breakpoint |

Dos preguntas directas del test de clase: con **`.table-striped`** «agregamos filas con colores alternos» (no bordes) y la clase de la tabla responsive es **`.table-responsive`** — y ojo, va en el **div contenedor**, no en la propia tabla. También existen clases contextuales de fila: `.table-success`, `.table-danger`, etc.

```html
<div class="table-responsive-md">
  <table class="table table-striped table-hover">
    <thead class="thead-dark">
      <tr><th>Item</th><th>Estado</th></tr>
    </thead>
    <tbody>
      <tr class="table-success"><td>A</td><td>Aprobado</td></tr>
      <tr class="table-danger"><td>B</td><td>Rechazado</td></tr>
    </tbody>
  </table>
</div>
```

### 3.2 Imágenes y figuras

| Clase | Efecto |
|---|---|
| `.img-fluid` | Responsive: `max-width: 100%; height: auto` |
| `.img-thumbnail` | Borde blanco redondeado estilo miniatura |
| `.rounded` / `.rounded-circle` | Esquinas redondeadas / círculo (imagen cuadrada) |
| `.mx-auto` + `.d-block` | Centra la imagen en horizontal |
| `.figure` / `.figure-img` / `.figure-caption` | Componente figura con pie de foto |

```html
<figure class="figure float-right ml-3">
  <img src="img.jpg" class="figure-img img-fluid rounded-circle" alt="Perfil">
  <figcaption class="figure-caption text-center">Pie de foto</figcaption>
</figure>
```

---

## Bloque 4 — Bootstrap 4: botones, formularios y flexbox

### 4.1 Botones

Clase base **`.btn`** sobre `<button>`, `<a>` o `<input>`, más el color contextual. Versión sólida y versión outline (contorno):

| Contexto | Sólido | Outline |
|---|---|---|
| Primary (azul) | `.btn-primary` | `.btn-outline-primary` |
| Secondary (gris) | `.btn-secondary` | `.btn-outline-secondary` |
| Success (verde) | `.btn-success` | `.btn-outline-success` |
| Danger (rojo) | `.btn-danger` | `.btn-outline-danger` |
| Warning (amarillo) | `.btn-warning` | `.btn-outline-warning` |

Modificadores: **`.btn-lg`** y **`.btn-sm`** (tamaño), **`.btn-block`** (100% de ancho), **`.btn-group`** y **`.btn-group-vertical`** (agrupar botones).

### 4.2 Formularios

| Clase | Uso |
|---|---|
| `.form-control` | En `<input>`, `<select>` y `<textarea>`: estilo completo del control |
| `.form-group` | Contenedor que da el espaciado correcto a label + control |
| `.form-inline` | Elementos en una sola fila horizontal (desde 576 px) |

### 4.3 Utilidades Flexbox (muy preguntado)

| Función | Clases |
|---|---|
| Alineación horizontal | `.justify-content-start` \| `-center` \| `-end` \| `-between` \| `-around` |
| Alineación vertical | `.align-items-start` \| `-center` \| `-end` \| `-baseline` \| `-stretch` |
| Orden visual | `.order-1` … `.order-12` |

> **CENTRADO PERFECTO (ejercicio típico):** para centrar un hijo en horizontal Y vertical dentro de una fila: `class="row justify-content-center align-items-center"`.

---

## Bloque 5 — Componentes con JavaScript y trampas

### 5.1 Atributos data-* que disparan componentes

| Componente | Disparador | Objetivo | Cierre |
|---|---|---|---|
| Modal | `data-toggle="modal"` | `data-target="#miModal"` | `data-dismiss="modal"` |
| Collapse / Navbar | `data-toggle="collapse"` | `data-target="#menu"` | — |
| Dropdown | `data-toggle="dropdown"` | — | — |

```html
<div class="modal fade" id="miModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Modal</h5>
        <button class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">Contenido...</div>
    </div>
  </div>
</div>
```

### 5.2 Trampas tipo test: Bootstrap 3 frente a Bootstrap 4

| Elemento | Incorrecto (BS3) | Correcto (BS4) |
|---|---|---|
| Imagen responsive | `.img-responsive` | `.img-fluid` |
| Tarjeta / panel | `.panel` / `.well` | `.card` |
| Flotados | `.pull-right` / `.pull-left` | `.float-right` / `.float-left` |
| Extra small | `.col-xs-6` | `.col-6` |
| Iconos integrados | Glyphicons | Eliminados (SVG / Font Awesome) |

Si en un test aparece una clase de la columna central, es el distractor: en Bootstrap 4 no existe.

### 5.3 Espaciado (márgenes y paddings)

Formato: **{propiedad}{lado}-{tamaño}**, por ejemplo `mt-3`, `px-2`, `mx-auto`.

| Parte | Valores |
|---|---|
| Propiedad | `m` = margin · `p` = padding |
| Lado | `t` (top) · `b` (bottom) · `l` (left) · `r` (right) · `x` (left+right) · `y` (top+bottom) |
| Tamaño | 0 = 0 · 1 = 0.25rem · 2 = 0.5rem · 3 = 1rem · 4 = 1.5rem · 5 = 3rem · auto |

---

## Preguntas de clase (con la respuesta correcta en negrita)

**1. Indica el selector de tipo identificador:**
- a) `.identificador { color: blue; }`
- **b) `#identificador { color: black; }`** ← la almohadilla es el selector de id
- c) `identificador { color: red; }`

**2. Indica el selector de tipo clase:**
- a) `#clase { color: brown; }`
- b) `clase { color: brown; }`
- c) `:clase { color: brown; }`
- **d) `.clase { color: brown; }`** ← el punto es el selector de clase

**3. ¿Cómo se aplica un estilo a todos los elementos de una página?**
- **a) Con el selector universal (`*`)**
- b) Con el selector identificador
- c) Con clases

**4. Indica cuáles son unidades relativas:**
- a) pt
- **b) em**
- c) px
- d) cm
- **e) %**

(pt, px y cm son absolutas.)

**5. «La unidad em es especialmente útil para establecer tamaños proporcionales al tamaño de fuente.»**
- **Verdadero** — em escala con el tamaño de fuente.
- Falso

**6. «El porcentaje (%) es útil para diseños fluidos y responsivos según la relación de los elementos con su contenedor padre.»**
- **Verdadero** — el % depende del contenedor padre.
- Falso

**7. ¿Qué propiedad se emplea para indicar la imagen de fondo de un elemento?**
- **a) `background-image`**
- b) `image`
- c) `background-img`

**8. ¿Qué propiedad se emplea para cambiar el color de fondo de un elemento?**
- a) `back-color`
- **b) `background-color`**
- c) `bg-color`

**9. Indica cuál es el valor en hexadecimal del color negro:**
- **a) `#000000`** ← es el formato hexadecimal pedido
- b) `RGB(0,0,0)`
- c) `black`

**10. Para definir que el color de fondo es verde se emplea:**
- a) `background-color: RGB(0,255,0);`
- b) `background-color: green;`
- c) `background-color: #00FF00;`
- **d) Todas son correctas** — RGB, nombre y hexadecimal valen

**11. Con la clase `.table-striped` en una tabla…**
- a) agregamos bordes en las filas y columnas
- b) agregamos bordes con puntos
- **c) agregamos filas con colores alternos** (efecto cebra)

**12. ¿Cuál es la clase que utilizamos en una tabla responsive?**
- a) `responsive-tab`
- **b) `table-responsive`** (va en el div que envuelve la tabla)
- c) `table-dark`

---

## Resumen de una línea por bloque

**CSS:** # = id, . = clase, * = todo; em y % son relativas; background-color e -image con guion completo; el formato que te pidan manda.

**Bootstrap:** .container > .row > .col-*; suma 12; breakpoints 576/768/992/1200; .table manda y .table-responsive va en el div; centrado perfecto = justify-content-center + align-items-center; en BS4 no hay .col-xs-*, .img-responsive ni .pull-*.
