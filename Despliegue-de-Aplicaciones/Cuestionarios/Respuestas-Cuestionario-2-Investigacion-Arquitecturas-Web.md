# Respuestas — Cuestionario 2: Actividad de Investigación Inicial (Modelos y Servicios Web)

**Módulo:** Despliegue de Aplicaciones Web (0614) · 2.º DAW  
**Unidad:** 1 — Arquitecturas y servidores web  
**Cuestionario original:** `Cuestionario de Investigación_ Arquitecturas Web.pdf`  
**Contenido:** 10 preguntas repartidas en los bloques I y II del cuestionario.

> **Nota metodológica.** Las respuestas se apoyan en los apuntes del módulo (`Teoria/DAW_Tema01_ArquitecturasWeb.md` y `Teoria/DAW_Tema02_ServidoresWeb.md`) y se contrastan con la documentación oficial vigente. Cuando el apunte describe una versión antigua de Debian/Apache y la instalación actual difiere —por ejemplo, `/var/www` frente a `/var/www/html`— se indica de forma expresa.

---

## Bloque I · Fundamentos de arquitecturas y pilas de software

### 1. Servidor web frente a servidor de aplicaciones

> *Partiendo de la comparativa entre servicios HTTP (como Apache HTTPD) y contenedores de servlets/aplicaciones (como Apache Tomcat), detalla qué funciones asume cada uno en una infraestructura multicapa, qué tipo de peticiones procesan de manera nativa y por qué no es recomendable delegar la entrega de ficheros estáticos de alto tráfico directamente en el motor de aplicaciones.*

**Respuesta.** En una infraestructura multicapa, ambos componentes tienen responsabilidades distintas:

| Aspecto | **Servidor web (Apache HTTPD)** | **Servidor de aplicaciones (Tomcat)** |
|---|---|---|
| Función principal | Entregar contenido HTTP, gestionar conexiones y servir recursos estáticos o delegar lo dinámico | Ejecutar la lógica de la aplicación: *servlets*, JSP, componentes de negocio |
| Peticiones nativas | Ficheros HTML, CSS, JavaScript, imágenes, vídeo, descargas; HTTP/HTTPS; contenido generado por CGI/FastCGI/PHP mediante módulos | Peticiones a *servlets*, JSP, APIs Java, sesiones, aplicaciones empaquetadas en WAR |
| Papel en la arquitectura | Frontal: terminación TLS, *virtual hosts*, caché, compresión, control de acceso, proxy inverso | Backend: lógica de negocio, acceso a datos, gestión de sesiones |
| Optimización | Muy eficiente sirviendo estáticos: `sendfile`, caché, MPM, servidores ligeros | Optimizado para ejecutar código Java, pero con más sobrecarga por petición |

**Por qué no conviene servir estáticos de alto tráfico desde el motor de aplicaciones.** Aunque Tomcat puede servir ficheros estáticos, hacerlo tiene inconvenientes:

- **Sobrecarga innecesaria:** cada petición pasa por el *pipeline* de *servlets*, la JVM, la gestión de hilos y, en su caso, la seguridad de la aplicación, consumiendo CPU y memoria que deberían dedicarse a la lógica de negocio.
- **Peor rendimiento:** un servidor web está optimizado para servir ficheros con llamadas al sistema eficientes y caché; un contenedor Java no lo está tanto.
- **Escalabilidad:** el motor de aplicaciones se convierte en cuello de botella para tráfico que no necesita lógica de negocio.
- **Seguridad y aislamiento:** exponer el contenedor de aplicaciones para todo el tráfico amplía la superficie de ataque; es mejor que solo el servidor web frontal esté publicado.
- **Separación de responsabilidades:** el servidor web puede cachear, comprimir, aplicar reglas de acceso y balancear; el de aplicaciones se concentra en el negocio.

La práctica habitual es colocar Apache/Nginx delante de Tomcat: el frontal sirve los estáticos y envía por proxy —HTTP o AJP— solo las peticiones dinámicas.

---

### 2. Renderizado y ejecución en ausencia de servidor HTTP

> *En el material se formula la pregunta de si es viable visualizar una página web sin que medie un servidor web. Explica técnicamente qué ocurre al abrir un fichero con el esquema `file://` en el navegador y qué restricciones de seguridad operan en dicho contexto frente al uso de peticiones asíncronas, políticas CORS y módulos ECMAScript locales.*

**Respuesta.** Sí es posible visualizar una página sin un servidor HTTP: basta con abrir un fichero local con el esquema `file://`. El navegador lee el archivo del sistema de archivos y lo interpreta como si fuera una respuesta HTML: renderiza el marcado, aplica CSS y ejecuta el JavaScript incrustado o los recursos locales a los que pueda acceder.

Sin embargo, el contexto `file://` es muy restrictivo por motivos de seguridad:

- **Origen opaco.** Cada fichero local se trata como un origen especial —a menudo `null`— y no comparte el mismo origen con otros ficheros. La **Same-Origin Policy** impide que un documento local acceda a recursos de otro directorio o de otro fichero como si fueran del mismo sitio.
- **Peticiones asíncronas bloqueadas.** `fetch()` o `XMLHttpRequest` hacia `file://` suelen fallar por **CORS**: el origen `null` no está autorizado y el navegador bloquea la lectura de la respuesta. No se puede usar `file://` como si fuera una API remota.
- **Módulos ECMAScript locales.** Los `<script type="module">` cargados desde `file://` también se bloquean por CORS, ya que los módulos se cargan con reglas de origen y el esquema local no las cumple.
- **Sin capacidades de servidor.** No hay ejecución de PHP, JSP, CGI ni acceso a bases de datos; tampoco hay cabeceras HTTP reales, códigos de estado, negociación de contenido ni sesiones del servidor.
- **Otras limitaciones.** Los *service workers* no funcionan en `file://`; las cookies y el almacenamiento local pueden estar restringidos; y algunos navegadores aplican políticas adicionales a los ficheros locales.

Por tanto, `file://` sirve para **prototipos, documentación local o pruebas muy básicas**, pero no reproduce el comportamiento de una aplicación web real. Para desarrollar y probar aplicaciones con módulos, `fetch`, cookies o CORS se necesita un servidor HTTP local —por ejemplo, `python3 -m http.server`, un servidor de desarrollo de Node o un Apache/Nginx—.

---

### 3. Transición y obsolescencia tecnológica

> *El texto de referencia aborda tecnologías históricas como los scripts CGI escritos en Perl/C, los Applets de Java y controles ActiveX/VBScript. Analiza las debilidades de seguridad, consumo de recursos por proceso e incompatibilidad multiplataforma que motivaron su abandono definitivo, indicando los estándares abiertos que cubren hoy sus funciones en el cliente y servidor.*

**Respuesta.**

**CGI en Perl/C.** CGI (*Common Gateway Interface*) fue un estándar temprano para conectar el servidor web con programas externos. Por cada petición, el servidor **creaba un proceso** —o ejecutaba un script—, lo que implicaba `fork`, `exec`, carga del intérprete y configuración del entorno. El coste era alto en CPU y memoria, y no escalaba bien con muchas peticiones concurrentes. Además, la seguridad era delicada: inyección de comandos, manejo inseguro de variables de entorno, permisos excesivos y scripts con vulnerabilidades. Hoy se sustituye por **FastCGI**, **PHP-FPM**, **WSGI/ASGI** (Python), aplicaciones Node.js o contenedores de aplicaciones, que mantienen procesos persistentes y evitan crear uno por petición.

**Applets de Java.** Los *applets* eran pequeñas aplicaciones Java que se ejecutaban en el navegador mediante un *plugin* de Java. Requerían una JVM instalada, tenían arranque lento, problemas de compatibilidad entre navegadores y versiones, y un modelo de seguridad —el *sandbox*— que sufrió múltiples vulnerabilidades. La industria abandonó el *plugin*: Java Applet quedó obsoleto y los navegadores dejaron de soportarlo. Su funcionalidad se cubre hoy con **HTML5, CSS3, JavaScript/ECMAScript, WebAssembly, Fetch, WebSocket, WebRTC** y APIs web estándar.

**ActiveX y VBScript.** ActiveX era una tecnología de Microsoft para ejecutar componentes COM dentro del navegador, especialmente en Internet Explorer. Solo funcionaba en Windows/IE, otorgaba acceso muy amplio al sistema y fue una fuente constante de vulnerabilidades y malware. VBScript, por su parte, estaba ligado a IE y a entornos Windows. Su dependencia de una plataforma y su modelo de seguridad los hicieron inviables en la Web abierta. Hoy se usan **JavaScript estándar**, **WebAssembly** y APIs del navegador, sin complementos propietarios; en el servidor, **ASP.NET Core**, **PHP**, **Node.js**, **Python** o **Java** con estándares abiertos.

**Conclusión.** El abandono se explica por la combinación de **coste por proceso**, **problemas de seguridad**, **dependencia de plugins/plataforma** y **falta de portabilidad**. Los estándares abiertos —HTML5, ECMAScript, WebAssembly, HTTP/2 y HTTP/3, TLS, FastCGI, WSGI/ASGI— cubren hoy las funciones que aquellas tecnologías intentaban resolver.

---

### 4. Comparativa de arquitecturas base (LAMP vs. WISA) y su virtualización

> *Analiza las diferencias organizativas y de licenciamiento entre el stack LAMP (Linux, Apache, MySQL, PHP) y la suite propietaria WISA (Windows, IIS, SQL Server, ASP.NET). Indica qué dificultades de mantenimiento presentaba el aprovisionamiento manual de estas pilas sobre el sistema operativo host y cómo se resuelven en la actualidad mediante contenedores Docker.*

**Respuesta.**

**Diferencias organizativas y de licenciamiento.**

| Dimensión | **LAMP** | **WISA** |
|---|---|---|
| Composición | Linux + Apache + MySQL/MariaDB + PHP/Perl/Python | Windows Server + IIS + SQL Server + ASP/ASP.NET |
| Licencia | Software libre, en gran parte GPL/BSD/Apache | Propietaria: licencias de Windows Server, SQL Server y herramientas |
| Coste | Bajo o nulo en licencias; coste en soporte y operación | Alto en licencias, especialmente SQL Server y Windows Server |
| Integración | Modular, piezas intercambiables, comunidad amplia | Integración vertical con Active Directory, .NET, Azure y herramientas Microsoft |
| Soporte | Comunitario o comercial (Red Hat, Canonical, etc.) | Soporte oficial de Microsoft |
| Filosofía | Flexibilidad y estándares abiertos | Ecosistema corporativo y soporte unificado |

**Dificultades del aprovisionamiento manual.** Instalar y configurar estas pilas directamente sobre el sistema operativo anfitrión presentaba problemas como:

- **Dependencias y versiones:** cada componente exige versiones concretas de librerías, extensiones, controladores y parches; los conflictos son frecuentes.
- **Configuración dispersa:** múltiples archivos (`apache2.conf`, `php.ini`, `my.cnf`, IIS `web.config`, etc.) difíciles de versionar y reproducir.
- **Deriva de configuración** (*configuration drift*): cada servidor acaba siendo un «copo de nieve» distinto, lo que complica el soporte y la réplica de entornos.
- **Aislamiento deficiente:** varias aplicaciones comparten el mismo sistema operativo y pueden interferir entre sí.
- **Despliegues lentos y propensos a errores**, con dependencia del orden de instalación.
- **Dificultad para reproducir** el entorno de desarrollo en producción y viceversa.

**Cómo lo resuelve Docker.** Docker empaqueta cada componente —y la aplicación— en **imágenes** inmutables descritas por un `Dockerfile`. A partir de ellas se crean **contenedores** aislados que comparten el kernel del host. Esto aporta:

- **Reproducibilidad:** la misma imagen produce el mismo entorno en desarrollo, pruebas y producción.
- **Aislamiento:** cada servicio (Apache, PHP, MySQL) corre en su contenedor, con sus dependencias y versiones.
- **Portabilidad:** la imagen funciona en cualquier host con Docker, independientemente del sistema operativo subyacente.
- **Versionado y despliegue continuo:** las imágenes se etiquetan y se despliegan mediante CI/CD.
- **Orquestación:** `docker compose` o Kubernetes permiten levantar pilas completas, escalar servicios y gestionar redes y volúmenes.
- **Ligereza:** al compartir el kernel, los contenedores son más ligeros que las máquinas virtuales tradicionales.

No obstante, Docker no elimina la necesidad de configurar bien las aplicaciones, gestionar secretos, persistir datos en volúmenes y aplicar seguridad en las imágenes.

---

### 5. Alojamientos múltiples y Virtual Hosts

> *Revisa la configuración del fichero por defecto en Apache (`000-default`) y las directivas `Listen`, `DocumentRoot` y `ServerName`. Explica el mecanismo exacto por el cual un mismo servidor físico con una sola dirección IPv4 pública y escuchando en los puertos estándar 80/443 es capaz de discriminar y servir sitios web independientes a través de la cabecera HTTP `Host`.*

**Respuesta.** Apache puede alojar varios sitios en un mismo servidor físico mediante **hosts virtuales** (*VirtualHost*). La configuración típica en Debian/Ubuntu es:

- `sites-available/000-default` (o `000-default.conf` en versiones actuales): sitio por defecto.
- `sites-enabled/`: enlaces simbólicos a los sitios activos, creados con `a2ensite`.
- `ports.conf`: contiene las directivas `Listen 80` y, si se habilita SSL, `Listen 443`.
- Cada `VirtualHost` define su `DocumentRoot`, `ServerName`, `ServerAlias`, logs y reglas propias.

**Mecanismo de discriminación.** El proceso es el siguiente:

1. **Escucha común.** Apache abre un *socket* en la dirección IP y el puerto indicados por `Listen` —por ejemplo, `0.0.0.0:80`—. Todas las peticiones que llegan a esa IP y puerto son aceptadas por el mismo servidor.
2. **Recepción de la petición HTTP.** Una vez establecida la conexión TCP, el cliente envía la petición HTTP. En HTTP/1.1 es obligatorio incluir la cabecera **`Host`**, por ejemplo `Host: www.empresa1.com`.
3. **Selección del host virtual.** Apache compara el valor de `Host` con los `ServerName` y `ServerAlias` de cada bloque `<VirtualHost>`. El bloque cuya coincidencia sea exacta —o la más específica— atiende la petición.
4. **Aplicación de la configuración.** Apache usa el `DocumentRoot` de ese host virtual para localizar el recurso solicitado, aplica sus directivas de acceso, logs, módulos y reglas, y genera la respuesta.
5. **Host por defecto.** Si ningún `ServerName`/`ServerAlias` coincide, o si la petición no trae `Host` (por ejemplo, HTTP/1.0), Apache utiliza el **host virtual por defecto**: el primero definido o el marcado con `_default_`. Por eso es importante configurar correctamente el sitio por defecto y no dejar contenido sensible en él.

**El caso de HTTPS.** En HTTPS, la cabecera `Host` viaja **cifrada** dentro del túnel TLS, por lo que el servidor no puede leerla antes de descifrar. Para elegir el certificado y el host virtual correcto se utiliza **SNI** (*Server Name Indication*), una extensión de TLS en la que el cliente indica el nombre del servidor durante el *handshake*. Apache, con `mod_ssl`, usa SNI para seleccionar el certificado y el `VirtualHost` adecuado. Sin SNI —o con clientes antiguos— se sirve el host virtual por defecto, lo que puede provocar errores de certificado.

En resumen: `Listen` define dónde escucha el servidor; `DocumentRoot` indica qué directorio sirve cada sitio; `ServerName`/`ServerAlias` identifican el nombre; y la cabecera `Host` —o SNI en HTTPS— permite discriminar entre varios sitios sobre una misma IP y puerto.

---

## Bloque II · Escalabilidad, balanceo e integración de servicios

### 6. Dimensionamiento: escalabilidad vertical vs. horizontal

> *A partir de los conceptos analizados en la documentación, establece un cuadro comparativo donde se evalúen las ventajas, limitaciones técnicas, costes asociados y puntos únicos de fallo (SPOF) al optar por el escalado vertical (*scale-up*, ampliación física/virtual del nodo) frente al escalado horizontal (*scale-out*, adición de nuevas instancias en granja).*

**Respuesta.**

| Criterio | **Escalabilidad vertical (scale-up)** | **Escalabilidad horizontal (scale-out)** |
|---|---|---|
| **Definición** | Aumentar los recursos de un único nodo: más CPU, RAM, disco, ancho de banda. | Añadir más nodos o instancias que reparten la carga. |
| **Ventajas** | Sencillez: no cambia la arquitectura ni el código; no requiere balanceador; fácil de administrar; buena para cargas monolíticas. | Mayor capacidad total; redundancia y alta disponibilidad; crecimiento gradual; uso de hardware commodity; permite tolerancia a fallos. |
| **Limitaciones técnicas** | Límite físico del hardware; rendimiento no lineal; requiere reinicio o migración; el sistema operativo y la aplicación deben soportar más recursos; no elimina el SPOF. | Complejidad: balanceador, sesiones, coherencia de datos, redes, despliegue distribuido; necesidad de aplicaciones preparadas (*stateless* o con estado compartido); mayor latencia entre nodos. |
| **Costes** | Alto coste por nodo: hardware especializado, licencias por núcleo, energía, refrigeración; el coste crece más rápido que la capacidad. | Coste más lineal: varios nodos estándar; coste operativo y de orquestación; inversión inicial en balanceo y observabilidad. |
| **Punto único de fallo (SPOF)** | **Sí:** todo el servicio depende de una sola máquina. Un fallo de hardware, del sistema operativo o de la aplicación deja el servicio caído. | **Reducido**, siempre que el balanceador y la base de datos también estén redundados. Si el balanceador o la BD son únicos, se convierten en nuevos SPOF. |
| **Escenario típico** | Aplicación monolítica, base de datos principal, cargas con estado difícil de distribuir. | Servidores web, APIs, microservicios, aplicaciones sin estado, *clusters*. |

**Conclusión.** El escalado vertical es la primera opción por simplicidad, pero tiene un techo físico y económico y no resuelve la alta disponibilidad. El horizontal es la base de las arquitecturas modernas, pero exige diseñar para la distribución: balanceo, sesiones compartidas o *stateless*, datos replicados y observabilidad. En la práctica se combinan ambos: se escala verticalmente hasta un punto razonable y se escala horizontalmente para tolerancia a fallos y crecimiento sostenido.

---

### 7. Problemática de la persistencia de sesiones en entornos distribuidos

> *Cuando se balancea tráfico entre varios servidores web o de aplicaciones idénticos, se rompe la afinidad del usuario con la memoria local de la máquina. Compara el uso tradicional de sticky sessions (persistencia por IP o cookie) y replicación en clúster frente al enfoque moderno de aplicaciones web sin estado (stateless), apoyadas en almacenamiento distribuido (como Redis/Memcached) o tokens firmados (JWT).*

**Respuesta.** Cuando hay varios servidores, la sesión ya no puede vivir solo en la memoria de uno de ellos. Las estrategias principales son:

**1. Sticky sessions (afinidad).** El balanceador asigna siempre al mismo usuario al mismo servidor, normalmente mediante una **cookie** o por **IP de origen**.

- *Ventajas:* sencillez; la sesión permanece en memoria local; no hay que cambiar la aplicación.
- *Inconvenientes:* desequilibrio de carga; si el nodo cae, se pierde la sesión; dificulta el despliegue y el *scaling* (nodos «calientes»); la afinidad por IP falla con NAT, proxies o usuarios móviles; no hay verdadera alta disponibilidad.

**2. Replicación en clúster.** Cada nodo replica sus sesiones a los demás.

- *Ventajas:* si un nodo falla, otro puede atender al usuario; transparencia.
- *Inconvenientes:* coste \(O(N^2)\), memoria duplicada, serialización, latencia y saturación de red; poco viable en clústeres grandes. Es útil en clústeres pequeños.

**3. Aplicaciones sin estado (*stateless*).** El servidor no guarda estado de sesión; cada petición es autónoma.

- **Almacenamiento distribuido:** la sesión se guarda en **Redis** o **Memcached**, accesible desde todos los nodos. Ventajas: escalabilidad, alta disponibilidad, desacoplamiento. Inconvenientes: dependencia de un servicio externo (que debe ser redundante), latencia de red y gestión de expiración/consistencia.
- **Tokens firmados (JWT):** el estado se transporta en un token firmado que el cliente envía en cada petición. Ventajas: no requiere almacenamiento central; escalabilidad y simplicidad. Inconvenientes: el token puede ser grande; la **revocación** es compleja; hay que proteger la clave de firma; no conviene incluir datos sensibles; expiración y renovación deben gestionarse bien.

**Comparativa rápida.**

| Estrategia | Escalabilidad | Tolerancia a fallos | Complejidad | Estado |
|---|---|---|---|---|
| Sticky sessions | Media | Baja (si cae el nodo) | Baja | En memoria local |
| Replicación | Baja/media | Alta en clúster pequeño | Media/alta | Replicado |
| Redis/Memcached | Alta | Alta si el store es redundante | Media | Externo compartido |
| JWT / stateless | Muy alta | Alta | Media | En el cliente |

La tendencia actual es diseñar aplicaciones **stateless** y externalizar el estado en Redis/Memcached o usar JWT, reservando las *sticky sessions* para casos concretos o migraciones.

---

### 8. Algoritmos de reparto de carga

> *El texto cita algoritmos básicos de balanceo como Round Robin y LRU. Explica el principio de funcionamiento de ambos esquemas aplicados al tráfico HTTP y documenta al menos otros dos algoritmos frecuentemente empleados en balanceadores de capa 7 (por ejemplo, Least Connections y balanceo ponderado por capacidad de nodo).*

**Respuesta.**

- **Round Robin.** Reparte las peticiones en orden circular entre los servidores disponibles. Es simple y adecuado cuando todos los nodos tienen capacidad similar y las peticiones son homogéneas. No mide la carga real. Su variante **Weighted Round Robin** asigna un peso a cada nodo y reparte proporcionalmente a su capacidad.
- **LRU (*Least Recently Used*).** Elige el servidor que lleva más tiempo sin recibir tráfico. Busca repartir y aprovechar la localidad de caché, pero no mide la carga actual ni las conexiones abiertas; con concurrencia exige sincronizar el estado y puede provocar condiciones de carrera o desequilibrios. Es más habitual en cachés que en balanceo puro.

**Otros algoritmos de capa 7:**

- **Least Connections.** Envía la petición al servidor con **menos conexiones activas**. Funciona bien cuando las peticiones tienen duración variable, porque refleja mejor la carga real que Round Robin.
- **Weighted Least Connections.** Combina *Least Connections* con pesos de capacidad: un nodo más potente recibe más conexiones antes de considerarse cargado.
- **IP Hash / Source IP Hash.** Calcula un *hash* de la IP del cliente y lo asigna a un nodo. Proporciona afinidad sin cookies, pero puede desequilibrar si muchas clientes comparten IP (NAT) y no tiene en cuenta la carga.
- **Least Response Time.** Considera el tiempo de respuesta medio y las conexiones activas; elige el nodo que se estima más rápido.
- **Random / Weighted Random.** Distribución aleatoria, con o sin pesos; sencilla y útil en grandes granjas.
- **Consistent Hashing.** Muy usado en cachés distribuidas: asigna claves a nodos de forma que al añadir o quitar nodos se muevan pocas claves.

En balanceadores de capa 7 también se puede aplicar afinidad por **cookie**, por URL o por cabecera, lo que permite mantener sesiones o enrutar según la aplicación.

---

### 9. Patrón Proxy Inverso y protocolo AJP

> *En la sección práctica del tema se expone la vinculación de Apache con Tomcat mediante directivas como `ProxyPass`, `BalancerMember` y el protocolo binario AJP por el puerto 8009. Justifica desde la perspectiva de la seguridad, la descarga de SSL/TLS y la administración de puertos por qué se coloca un servidor web frontal en lugar de exponer directamente el puerto 8080 de Tomcat hacia redes públicas.*

**Respuesta.** Colocar Apache como **proxy inverso** delante de Tomcat aporta ventajas claras:

**Seguridad.**

- Solo se publican los puertos **80/443** del servidor frontal; Tomcat y su puerto **8080** quedan en la red interna o escuchando en `localhost`.
- El servidor frontal puede aplicar **WAF** (ModSecurity), reglas de acceso por IP, autenticación, limitación de tasa, filtrado de URLs y cabeceras de seguridad.
- Se oculta la topología interna y la versión de Tomcat, reduciendo la información disponible para un atacante.
- Se evita exponer el **Tomcat Manager**, la consola de administración y las aplicaciones internas.
- AJP debe protegerse: se limita a `localhost`, se usa un **secreto compartido** (`secret`) y no se publica el puerto 8009, porque AJP no está pensado para Internet y podría permitir acceso no autorizado si se expone.

**Descarga de SSL/TLS (*SSL offloading*).**

- Apache gestiona los certificados, el *handshake* TLS, la renovación (por ejemplo, con Let's Encrypt) y las políticas de cifrado.
- Tomcat recibe tráfico interno sin cifrar —o cifrado de forma opcional—, lo que simplifica su configuración y reduce el coste de CPU en la JVM.
- Se centraliza la redirección HTTP→HTTPS y la configuración de HSTS.

**Administración de puertos y servicios.**

- Un único punto de entrada facilita *virtual hosts*, nombres DNS, redirecciones, compresión, caché de estáticos y balanceo entre varios Tomcat.
- Se pueden hacer despliegues y reinicios de Tomcat sin cambiar la URL pública.
- Los logs de acceso y error se centralizan en Apache.
- Se puede aplicar **mantenimiento controlado**: sacar un nodo del balanceador, actualizarlo y volver a incluirlo.

**Configuración típica.**

```apache
<Proxy balancer://tomcat_cluster>
    BalancerMember ajp://127.0.0.1:8009
</Proxy>

ProxyPreserveHost On
ProxyPass /app/ balancer://tomcat_cluster/app/
ProxyPassReverse /app/ balancer://tomcat_cluster/app/
```

`ProxyPass` dirige las peticiones al *cluster*; `BalancerMember` define el nodo y el protocolo; `ProxyPassReverse` reescribe las cabeceras de redirección para que el cliente no vea la URL interna; `ProxyPreserveHost` conserva el `Host` original.

En resumen: el frontal permite **defensa en profundidad**, **offloading TLS**, **centralización** y **escalabilidad**, mientras Tomcat se dedica a ejecutar la aplicación en un entorno interno controlado.

---

### 10. Evolución en la administración de servicios en entornos GNU/Linux

> *En las guías del tema se hace referencia a la manipulación directa de scripts SysV en la ruta `/etc/init.d/apache2` y al uso de `apachectl` sobre distribuciones Debian antiguas. Investiga qué gestor de sistema e inicio adoptaron las distribuciones Linux actuales (como Debian, Ubuntu o RHEL) e indica la sintaxis exacta con `systemctl` para iniciar, reiniciar, detener, comprobar el estado detallado y habilitar el arranque automático del servicio web.*

**Respuesta.** Las distribuciones GNU/Linux actuales —Debian, Ubuntu, RHEL, Fedora, CentOS Stream, openSUSE— adoptaron **systemd** como gestor de sistema y de servicios. Los scripts SysV de `/etc/init.d/` y `apachectl` se mantienen por compatibilidad, pero el mecanismo nativo es systemd, que gestiona el servicio mediante una *unit* (`apache2.service` en Debian/Ubuntu, `httpd.service` en RHEL/Fedora).

Sintaxis con `systemctl` para Apache en Debian/Ubuntu:

```bash
# Iniciar
sudo systemctl start apache2.service

# Reiniciar (corta y vuelve a arrancar)
sudo systemctl restart apache2.service

# Detener
sudo systemctl stop apache2.service

# Comprobar el estado detallado
systemctl status apache2.service --no-pager -l

# Habilitar el arranque automático
sudo systemctl enable apache2.service

# Habilitar y arrancar en un solo paso
sudo systemctl enable --now apache2.service

# Deshabilitar el arranque automático
sudo systemctl disable apache2.service

# Recargar la configuración sin cortar el servicio (si el servicio lo soporta)
sudo systemctl reload apache2.service

# Comprobar si está activo / habilitado
systemctl is-active apache2.service
systemctl is-enabled apache2.service
```

En RHEL/Fedora el nombre es `httpd.service`:

```bash
sudo systemctl start httpd.service
sudo systemctl status httpd.service --no-pager -l
sudo systemctl enable --now httpd.service
```

Para diagnosticar problemas:

```bash
sudo journalctl -u apache2.service -xe
sudo journalctl -u apache2.service --since "1 hour ago"
```

También siguen funcionando los comandos de compatibilidad:

```bash
sudo service apache2 start
sudo service apache2 status
sudo apachectl configtest
sudo apachectl graceful
```

Pero en sistemas actuales se recomienda **systemctl** para el ciclo de vida del servicio y `apachectl configtest` para validar la configuración antes de recargar. La ventaja de systemd es la gestión unificada de dependencias, el arranque en paralelo, el registro centralizado en `journalctl` y la posibilidad de reiniciar servicios automáticamente si fallan.

---

## Fuentes consultadas

### Documentación del módulo

- `Teoria/DAW_Tema01_ArquitecturasWeb.md` — Arquitecturas web, LAMP/WISA, escalabilidad, balanceo, Apache/Tomcat, AJP, WAR.
- `Teoria/DAW_Tema02_ServidoresWeb.md` — Servidores web, estático/dinámico, HTTP/HTTPS, MIME, virtual hosts, módulos, SSL, autenticación, logs y despliegue.

### Documentación oficial y estándares

- Apache HTTP Server Documentation: <https://httpd.apache.org/docs/>
- Apache Tomcat Documentation: <https://tomcat.apache.org/tomcat-9.0-doc/>
- Debian Wiki — Apache: <https://wiki.debian.org/Apache>
- systemd — `systemctl` manual: <https://www.freedesktop.org/software/systemd/man/systemctl.html>
- Docker Documentation: <https://docs.docker.com/>
- MDN Web Docs — Same-origin policy, CORS, MIME types, `file://`: <https://developer.mozilla.org/>
- RFC 9110 — HTTP Semantics: <https://www.rfc-editor.org/rfc/rfc9110>
- RFC 8446 — TLS 1.3: <https://www.rfc-editor.org/rfc/rfc8446>
- RFC 7519 — JSON Web Token (JWT): <https://www.rfc-editor.org/rfc/rfc7519>
- RFC 6265 — HTTP State Management Mechanism (cookies): <https://www.rfc-editor.org/rfc/rfc6265>
- OWASP — Session Management Cheat Sheet: <https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html>
