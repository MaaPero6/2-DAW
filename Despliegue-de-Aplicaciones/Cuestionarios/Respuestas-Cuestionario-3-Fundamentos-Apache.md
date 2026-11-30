# Respuestas — Cuestionario 3: Fundamentos y Configuración de Apache (Unidad 2)

**Módulo:** Despliegue de Aplicaciones Web (0614) · 2.º DAW  
**Unidad:** 2 — Configuración y administración de servidores web  
**Cuestionario original:** `Cuestionario (Unidad 2).pdf`  
**Contenido:** 8 preguntas sobre instalación, páginas estáticas y dinámicas, HTTP/HTTPS, MIME, certificados y virtual hosts.

> **Nota metodológica.** Las respuestas se apoyan en los apuntes del módulo (`Teoria/DAW_Tema02_ServidoresWeb.md`) y se contrastan con la documentación oficial vigente. Cuando el apunte describe una versión antigua de Debian/Apache y la instalación actual difiere —por ejemplo, `/var/www` frente a `/var/www/html`— se indica de forma expresa.

---

### 1. Rutas y estructura predeterminada

> *Según el documento de la unidad, al instalar Apache en un sistema GNU/Linux Debian, ¿en qué directorio exacto se crea por defecto la página web inicial (`index.html`) y qué archivo de configuración contiene las directivas predeterminadas para dicha página?*

**Respuesta.** Según el documento de la unidad —basado en Debian 6—, la página inicial se crea en:

- **Directorio:** `/var/www/`
- **Archivo:** `/var/www/index.html`
- **Configuración:** el sitio por defecto se define en `/etc/apache2/sites-available/default`, que se activa mediante el enlace en `/etc/apache2/sites-enabled/000-default`. La directiva `DocumentRoot` de ese archivo apunta a `/var/www`, y el `index.html` contiene el mensaje «It Works!».

**Matiz para instalaciones actuales.** En Debian/Ubuntu modernos, la ruta por defecto es `/var/www/html/index.html` y el sitio se configura en `/etc/apache2/sites-available/000-default.conf` (enlazado como `/etc/apache2/sites-enabled/000-default.conf`). El archivo principal `/etc/apache2/apache2.conf` contiene la configuración global y los `Include` de los sitios y módulos. La respuesta del temario es la primera; la segunda es la que se encuentra en una instalación actual.

---

### 2. Concepto técnico de página estática

> *Basándote en el texto, justifica por qué una página web cuyo contenido es actualizado manualmente con cierta frecuencia (por ejemplo, un manual de instrucciones) sigue considerándose «estática» y qué requisito técnico marca la diferencia con una página «dinámica».*

**Respuesta.** Una página es **estática** no porque su contenido nunca cambie, sino porque, **en el momento de la petición, no se ejecuta código del lado del servidor ni del cliente para generar el contenido**. El manual de instrucciones puede actualizarse manualmente cada semana: mientras siga siendo un archivo HTML/CSS que el servidor entrega tal cual, sigue siendo estático.

La diferencia técnica con una página **dinámica** es la **ejecución de código**:

- Dinámica de servidor: PHP, JSP, ASP, Python, Node.js, etc. El servidor ejecuta código, consulta una base de datos y genera el HTML en cada petición.
- Dinámica de cliente: JavaScript que modifica el DOM, realiza peticiones asíncronas o adapta el contenido al usuario/navegador.

Por tanto, el requisito que marca la diferencia no es la frecuencia de actualización ni el uso de imágenes o animaciones, sino la **intervención de código en la generación o adaptación del contenido**. Una página estática puede actualizarse a mano tantas veces como se quiera; lo que no hace es generarse dinámicamente en cada acceso.

---

### 3. Impacto del contenido dinámico

> *¿Qué consecuencias tiene para un servidor web tener que ofrecer páginas dinámicas en lugar de estáticas en términos de consumo de recursos (CPU y memoria), administración y seguridad (gestión de módulos)?*

**Respuesta.** El contenido dinámico tiene un coste mayor en varios frentes:

**Consumo de CPU y memoria.**

- Cada petición puede requerir ejecutar un intérprete (PHP, Python, Java), procesar plantillas, consultar una base de datos y serializar la respuesta.
- Los procesos o hilos del intérprete consumen memoria adicional: *pools* de PHP-FPM, JVM de Tomcat, workers de Node.js, etc.
- Aumenta la latencia y disminuye el número de peticiones por segundo que el servidor puede atender.
- La caché es más compleja: el contenido puede variar por usuario, sesión o datos, por lo que no siempre se puede cachear.

**Administración.**

- Hay que instalar, configurar y actualizar módulos adicionales (`mod_php`, `mod_cgi`, `mod_wsgi`, `mod_proxy`, conectores de Tomcat, etc.).
- Aumentan las dependencias: librerías, extensiones, controladores de base de datos, versiones de intérpretes.
- La configuración es más compleja: permisos de escritura, sesiones, *uploads*, límites de memoria y tiempo de ejecución.
- El despliegue y la monitorización requieren más atención: logs de aplicación, errores de base de datos, agotamiento de *pools*.

**Seguridad.**

- La superficie de ataque crece: inyección SQL, XSS, inclusión de archivos, ejecución remota de código, vulnerabilidades en módulos y dependencias.
- Los módulos de ejecución deben configurarse con permisos mínimos y aislados.
- Las sesiones y cookies requieren protección (HTTPS, `HttpOnly`, `Secure`, `SameSite`).
- Es necesario mantener actualizados el intérprete, las librerías y el propio servidor web.

En resumen: el contenido estático es más barato, rápido y sencillo de asegurar; el dinámico aporta flexibilidad, pero exige más recursos, administración y controles de seguridad.

---

### 4. Comunicaciones HTTP vs HTTPS

> *Explica las diferencias fundamentales en el flujo de información entre el navegador y el servidor al utilizar el protocolo HTTP frente a HTTPS, indicando además qué puertos TCP tiene asignados por defecto cada uno en la configuración de Apache.*

**Respuesta.** La diferencia esencial es el **cifrado y la autenticación**:

**HTTP.**

- El navegador resuelve el dominio por DNS, conecta al servidor en el puerto **80** y envía la petición en **texto claro**.
- La respuesta también viaja sin cifrar.
- Cualquier intermediario que intercepte el tráfico —un *sniffer*, un proxy, un atacante en la red— puede leer o modificar la información.
- No hay verificación de la identidad del servidor mediante certificados.
- Apache escucha con `Listen 80`.

**HTTPS.**

- El navegador conecta al puerto **443** e inicia una **negociación TLS** antes de enviar la petición HTTP.
- El servidor presenta su **certificado digital**; el navegador comprueba que lo firma una **Autoridad de Certificación** de confianza, que el nombre coincide y que no está caducado.
- Si la validación es correcta, se establece una sesión cifrada con claves simétricas; a partir de ahí, la petición y la respuesta viajan cifradas.
- HTTPS aporta **confidencialidad**, **integridad** y **autenticación** del servidor.
- Tiene un coste adicional de CPU por el *handshake* y el cifrado, aunque TLS 1.3 y el hardware actual lo reducen mucho.
- Apache escucha con `Listen 443` y requiere `SSLEngine on`, `SSLCertificateFile` y `SSLCertificateKeyFile`.

**Puertos por defecto en Apache:**

```apache
Listen 80    # HTTP
Listen 443   # HTTPS
```

Ambos puertos pueden cambiarse, pero entonces el usuario debe indicarlo en la URL (`http://servidor:8080`, `https://servidor:4333`). HTTPS no sustituye a HTTP: puede haber HTTP y HTTPS conviviendo, y lo habitual es redirigir HTTP a HTTPS.

---

### 5. Certificados y confianza

> *El servidor Apache tiene la capacidad de emitir sus propios certificados digitales. Si utilizamos un certificado creado por el propio servidor para una página accesible de forma pública en Internet, ¿cómo reaccionará el navegador del cliente al recibirlo y cuál es el motivo técnico de esta reacción?*

**Respuesta.** El navegador mostrará una **advertencia de seguridad** y bloqueará la conexión hasta que el usuario decida continuar. Los mensajes habituales son:

- Chrome/Edge: `NET::ERR_CERT_AUTHORITY_INVALID` o `NET::ERR_CERT_COMMON_NAME_INVALID`.
- Firefox: `SEC_ERROR_UNKNOWN_ISSUER` (o `sec_error_untrusted_issuer` en versiones antiguas).

**Motivo técnico.** El certificado es **autofirmado**: lo firma el propio servidor Apache, que actúa como su propia Autoridad de Certificación. El navegador solo confía en un conjunto preinstalado de **Autoridades de Certificación (AC) de confianza** —y en las que el usuario haya añadido manualmente—. Como la AC que firma el certificado no está en esa lista, el navegador no puede verificar la identidad del servidor y considera que el certificado no es de confianza.

El usuario puede añadir una **excepción** y continuar; en ese caso la comunicación sigue cifrada, pero la autenticación del servidor no está garantizada frente a un atacante. En un sitio público esto es inaceptable: los usuarios probablemente abandonarán la página. Los certificados autofirmados son aceptables en:

- Entornos internos o de pruebas.
- Servidores de desarrollo.
- Casos en los que el usuario acepta explícitamente el riesgo.

Para un sitio público se debe usar un certificado emitido por una AC de confianza —por ejemplo, **Let's Encrypt**, gratuito y automatizable— o un certificado corporativo.

---

### 6. Estándar y cabeceras MIME

> *Define la utilidad del estándar MIME en las comunicaciones web. Indica mediante qué campo exacto de la cabecera de respuesta HTTP avisa el servidor al navegador del tipo de datos, y qué hace el programa cliente si un archivo carece de un tipo MIME especificado.*

**Respuesta.** **MIME** (*Multipurpose Internet Mail Extensions*) es el estándar que define cómo identificar y transferir contenido de distintos tipos —texto, imagen, audio, vídeo, aplicaciones— a través de Internet. En la Web permite que el navegador sepa **qué es** cada recurso y **cómo debe tratarlo**: renderizar HTML, aplicar CSS, ejecutar JavaScript, mostrar una imagen o descargar un archivo.

El servidor comunica el tipo mediante el campo **`Content-Type`** de la cabecera de respuesta HTTP:

```http
Content-Type: text/html; charset=UTF-8
Content-Type: text/css
Content-Type: image/png
Content-Type: application/json
```

El cliente, por su parte, anuncia en la cabecera **`Accept`** los tipos que está dispuesto a recibir (`Accept: text/html,application/xhtml+xml,...`). Si el recurso carece de `Content-Type`:

- El servidor puede haber aplicado un **tipo por defecto** (`DefaultType`) o haberlo deducido por la extensión mediante `/etc/mime.types`.
- Si aun así no hay tipo, muchos servidores envían `application/octet-stream`, lo que suele provocar que el navegador **descargue** el archivo en lugar de renderizarlo.
- Algunos navegadores aplican **MIME sniffing**: inspeccionan el contenido para adivinar el tipo. Este comportamiento puede ser un riesgo de seguridad; por ello se recomienda enviar `X-Content-Type-Options: nosniff` para impedir la interpretación de tipos no declarados.

En resumen: MIME y `Content-Type` permiten la interoperabilidad; sin ellos, el cliente debe adivinar o descargar el recurso, con resultados inconsistentes y posibles riesgos.

---

### 7. Directivas MIME en Apache

> *Diferencia el comportamiento y la finalidad técnica de las directivas `DefaultType` y `ForceType` a la hora de configurar cómo debe servir Apache los archivos.*

**Respuesta.**

- **`DefaultType`** establece el tipo MIME que Apache asigna a los archivos **cuando no puede determinar el tipo por la extensión** ni por otra regla. Es un **valor de respaldo**:

  ```apache
  DefaultType text/plain
  ```

  Con esta directiva, un archivo sin extensión conocida se sirve como `text/plain` en lugar de provocar una descarga o un tipo genérico. En Apache 2.4 `DefaultType` está obsoleta; se recomienda usar `ForceType` o `AddType` según el caso.

- **`ForceType`** **fuerza** que todos los archivos del contexto donde se aplica —`<Directory>`, `<Location>`, `<Files>`— se sirvan con el tipo MIME indicado, **independientemente de su extensión**:

  ```apache
  <Files "*.gif">
      ForceType image/gif
  </Files>
  ```

  También se puede aplicar a un directorio completo:

  ```apache
  <Directory "/var/www/datos">
      ForceType application/octet-stream
  </Directory>
  ```

  Es útil cuando los archivos no tienen extensión o cuando se quiere evitar que el navegador los interprete de otra forma —por ejemplo, forzar descarga de binarios—.

**Diferencia clave.** `DefaultType` actúa como **fallback** solo si no se puede determinar el tipo; `ForceType` **sobrescribe** el tipo que se deduciría por la extensión y se aplica a todos los archivos del ámbito configurado. `ForceType` tiene prioridad sobre la detección automática.

---

### 8. Concepto base de VirtualHosts

> *¿Para qué sirve configurar hosts virtuales (`virtualhosts`) en un servidor web y cómo interactúan las directivas definidas de forma global en el archivo principal `apache2.conf` con cada uno de los `virtualhosts` creados de forma independiente?*

**Respuesta.** Los **hosts virtuales** permiten alojar **varios sitios web independientes en un mismo servidor físico**, compartiendo una o varias direcciones IP y los puertos 80/443. Cada sitio puede tener su propio `DocumentRoot`, `ServerName`, `ServerAlias`, logs, reglas de acceso, certificado SSL y configuración de aplicación. Sin hosts virtuales, un servidor solo podría servir un sitio por IP/puerto.

En Debian/Ubuntu se organizan así:

- `/etc/apache2/sites-available/`: definiciones de cada sitio.
- `/etc/apache2/sites-enabled/`: enlaces simbólicos a los sitios activos, creados con `a2ensite`.
- `/etc/apache2/apache2.conf`: configuración global.

**Interacción con `apache2.conf`.** Apache aplica un modelo de **herencia y fusión**:

1. Las directivas globales de `apache2.conf` —por ejemplo, `Timeout 300`, `ServerTokens`, `LogLevel`, `Include` de módulos— se aplican a **todos** los hosts virtuales.
2. Cada `<VirtualHost>` puede **sobrescribir** las directivas globales que sean aplicables a su ámbito. Por ejemplo, si el host virtual define su propio `CustomLog`, ese sustituye al global para ese sitio; si no lo define, hereda el global.
3. Algunas directivas solo tienen sentido en el ámbito global —`Listen`, `LoadModule`— y otras pueden aparecer en ambos —`DocumentRoot`, `ServerName`, `ErrorLog`—.
4. El **host virtual por defecto** —el primero o el marcado con `_default_`— atiende las peticiones que no coinciden con ningún `ServerName`/`ServerAlias`, y también hereda la configuración global.

Ejemplo:

```apache
# apache2.conf (global)
Timeout 300
ServerTokens Prod

# sites-available/empresa1.conf
<VirtualHost *:80>
    ServerName www.empresa1.com
    ServerAlias empresa1.com
    DocumentRoot /var/www/empresa1
    ErrorLog ${APACHE_LOG_DIR}/empresa1-error.log
    CustomLog ${APACHE_LOG_DIR}/empresa1-access.log combined
</VirtualHost>
```

`empresa1` hereda `Timeout` y `ServerTokens`, pero define su propio `DocumentRoot` y sus logs. Así se evita repetir la configuración común y se mantiene cada sitio aislado y fácil de administrar.

---

## Fuentes consultadas

### Documentación del módulo

- `Teoria/DAW_Tema02_ServidoresWeb.md` — Servidores web, estático/dinámico, HTTP/HTTPS, MIME, virtual hosts, módulos, SSL, autenticación, logs y despliegue.

### Documentación oficial y estándares

- Apache HTTP Server Documentation: <https://httpd.apache.org/docs/>
- Debian Wiki — Apache: <https://wiki.debian.org/Apache>
- MDN Web Docs — MIME types, Same-origin policy, `Content-Type`: <https://developer.mozilla.org/>
- RFC 9110 — HTTP Semantics: <https://www.rfc-editor.org/rfc/rfc9110>
- RFC 8446 — TLS 1.3: <https://www.rfc-editor.org/rfc/rfc8446>
