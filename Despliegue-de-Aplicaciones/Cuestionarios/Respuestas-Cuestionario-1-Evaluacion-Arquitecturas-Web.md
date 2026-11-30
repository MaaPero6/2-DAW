# Respuestas — Cuestionario 1: Prueba de Evaluación y Estudio (Implantación de Arquitecturas Web)

**Módulo:** Despliegue de Aplicaciones Web (0614) · 2.º DAW  
**Unidad:** 1 — Arquitecturas y servidores web  
**Cuestionario original:** `Cuestionario de Evaluación y Estudio - Implantación de Arquitecturas Web.pdf`  
**Contenido:** 14 preguntas repartidas en los bloques I y II del cuestionario.

> **Nota metodológica.** Las respuestas se apoyan en los apuntes del módulo (`Teoria/DAW_Tema01_ArquitecturasWeb.md` y `Teoria/DAW_Tema02_ServidoresWeb.md`) y se contrastan con la documentación oficial vigente. Cuando el apunte describe una versión antigua de Debian/Apache y la instalación actual difiere —por ejemplo, `/var/www` frente a `/var/www/html`— se indica de forma expresa.

---

## Bloque I · Conceptos fundamentales de arquitectura web

### 1. Enumera e identifica brevemente los tres elementos fundamentales que intervienen en el esquema de funcionamiento de los servicios web.

> *Enumera e identifica brevemente los tres elementos fundamentales que intervienen en el esquema de funcionamiento de los servicios web.*

**Respuesta.** Los tres elementos son:

| Elemento | Función |
|---|---|
| **Proveedor** | Diseña, desarrolla e implementa el servicio y lo pone a disposición de los usuarios. Es quien publica la aplicación o el contenido. |
| **Consumidor** | Accede al componente para utilizar los servicios que este presta. Normalmente es el usuario final a través de un navegador o de un cliente HTTP. |
| **Agente** | Actúa como enlace entre proveedor y consumidor; se encarga de la publicación, búsqueda y localización del servicio. En la Web este papel lo desempeñan los directorios, buscadores, registros de servicios y, en general, la infraestructura de resolución y descubrimiento. |

---

### 2. Describe las tres capas que componen genéricamente un modelo de arquitectura web y cita un ejemplo representativo de software asociado a cada una.

> *Describe las tres capas que componen genéricamente un modelo de arquitectura web y cita un ejemplo representativo de software asociado a cada una.*

**Respuesta.** Desde el punto de vista físico y de despliegue, la arquitectura web se organiza habitualmente en tres capas:

1. **Capa de base de datos.** Almacena y estructura la información. Ejemplos: **MySQL/MariaDB**, **PostgreSQL** o **SQL Server**.
2. **Capa de servidores de aplicaciones web.** Recibe las peticiones, ejecuta la lógica de la aplicación y genera la respuesta. Ejemplos: **Apache HTTP Server**, **Apache Tomcat**, **Nginx** o **WildFly**.
3. **Capa de clientes.** Interpreta y presenta la respuesta al usuario. Ejemplos: **Firefox**, **Google Chrome**, **Microsoft Edge** o cualquier navegador.

Complementariamente, desde el punto de vista lógico, el modelo MVC distingue tres capas: **presentación** (vistas), **negocio** (controladores y servicios) y **acceso a datos** (DAOs/repositorios). No deben confundirse ambas clasificaciones: la primera describe dónde se ejecuta cada componente; la segunda, cómo se separan las responsabilidades del código.

---

### 3. Explica la diferencia técnica sustancial en el ciclo de vida y lugar de ejecución entre tecnologías como PHP/ASP y lenguajes de script como JavaScript.

> *Explica la diferencia técnica sustancial en el ciclo de vida y lugar de ejecución entre tecnologías como PHP/ASP y lenguajes de script como JavaScript.*

**Respuesta.** La diferencia principal es el **lado de ejecución**:

- **PHP y ASP son tecnologías de servidor.** El código se ejecuta en el servidor web —mediante un módulo (`mod_php`) o un intérprete CGI/FastCGI—, se procesa la petición, se accede a la base de datos si procede y el servidor devuelve al cliente únicamente el **resultado** generado, normalmente HTML. El código fuente PHP/ASP **no se envía al navegador**, por lo que puede contener lógica sensible. Su ciclo de vida está ligado a la petición HTTP: el intérprete se ejecuta en el servidor, genera la respuesta y esta se transmite.
- **JavaScript es, originalmente, una tecnología de cliente.** El código se descarga como texto y lo ejecuta el **motor JavaScript del navegador** (V8, SpiderMonkey, JavaScriptCore). El usuario puede ver el código fuente, desactivar JavaScript o modificarlo; por tanto, nunca debe contener secretos ni decisiones de seguridad. Su ciclo de vida comienza después de recibir la respuesta y continúa mientras la página permanece cargada.

En resumen: PHP/ASP generan la página **antes** de enviarla; JavaScript se ejecuta **después** de recibirla, en el navegador. JavaScript también puede ejecutarse en servidor con Node.js, pero ese no es su modelo tradicional ni el que describe el temario.

---

### 4. ¿Qué diferencias estructurales y de separación de responsabilidades existen entre el denominado «Modelo 1» y el «Modelo 2» de aplicaciones web?

> *¿Qué diferencias estructurales y de separación de responsabilidades existen entre el denominado «Modelo 1» y el «Modelo 2» de aplicaciones web?*

**Respuesta.**

- **Modelo 1.** Es el modelo clásico basado en CGI y scripts —típicamente en Perl o C—. En un mismo script se mezclan la **presentación**, la **lógica de negocio** y el **acceso a datos**: el programa recibe la petición, ejecuta las consultas, decide qué mostrar y genera directamente el HTML. Esta ausencia de separación dificulta el mantenimiento, la reutilización y las pruebas. Su variante **Modelo 1.5** introduce JSP y *servlets*: la presentación se traslada a las JSP y los *beans* asumen parte del negocio y de los datos, pero sin un controlador de navegación formal.
- **Modelo 2.** Incorpora el patrón **MVC** (*Model-View-Controller*) y un **controlador de navegación**. El controlador —normalmente un *servlet*— recibe la petición, valida y coordina la lógica de negocio, invoca al modelo (JavaBeans, servicios, DAOs) y selecciona la vista adecuada (JSP). La vista se limita a presentar los datos; el modelo contiene las reglas y el acceso a datos. El resultado es una separación clara de responsabilidades, mayor mantenibilidad, mejor testabilidad y posibilidad de reutilizar el modelo con distintas vistas.

La diferencia esencial, por tanto, no es solo tecnológica —CGI frente a *servlets*—, sino **arquitectónica**: el Modelo 2 separa explícitamente presentación, control y negocio, mientras que el Modelo 1 los concentra en el mismo script.

---

### 5. Desglosa los cuatro componentes principales (sistema operativo, servidor web, base de datos y lenguaje de backend) que configuran respectivamente las pilas LAMP y WISA.

> *Desglosa los cuatro componentes principales (sistema operativo, servidor web, base de datos y lenguaje de backend) que configuran respectivamente las pilas LAMP y WISA.*

**Respuesta.**

| Componente | **LAMP** | **WISA** |
|---|---|---|
| Sistema operativo | **Linux** | **Windows Server** |
| Servidor web | **Apache HTTP Server** | **IIS** (*Internet Information Services*) |
| Base de datos | **MySQL** (o MariaDB) | **Microsoft SQL Server** |
| Lenguaje de backend | **PHP** (también Perl o Python) | **ASP / ASP.NET** |
| Licencia | Libre, código abierto | Propietaria, licencias de Microsoft |

LAMP es la pila de referencia del software libre y suele emplearse en Linux; WISA es la pila integrada de Microsoft, con mayor integración con Active Directory, .NET y herramientas corporativas, pero con costes de licencia y dependencia de proveedor.

---

### 6. ¿En qué se diferencian el modo de operación y la capacidad de inspección de un balanceador de carga hardware tradicional frente a un balanceador hardware HTTP?

> *¿En qué se diferencian el modo de operación y la capacidad de inspección de un balanceador de carga hardware tradicional frente a un balanceador hardware HTTP?*

**Respuesta.**

- **Balanceador hardware tradicional.** Trabaja principalmente en **capa 4** (transporte). Distribuye conexiones TCP/IP entre los servidores según algoritmos como *Round Robin* o *LRU*, sin interpretar el contenido HTTP. Es muy rápido y sencillo, pero **no garantiza la afinidad de sesión**: no sabe qué usuario ha iniciado sesión en qué máquina, por lo que obliga a usar *cookies*, una base de datos compartida o *sticky sessions* a nivel de red. Tampoco puede tomar decisiones basadas en la URL, cabeceras o cookies.
- **Balanceador hardware HTTP.** Trabaja en **capa 7** (aplicación). Inspecciona el paquete HTTP —método, URL, cabeceras, cookies— y puede mantener la **relación usuario-máquina**, lo que permite conservar la sesión en el mismo servidor. Es más inteligente que el balanceador hardware puro y, al estar implementado en hardware especializado, ofrece un rendimiento muy alto; por ello es una solución muy aceptada en entornos de alta carga. Su coste suele ser mayor y su configuración, más compleja.

En definitiva: el balanceador tradicional reparte **conexiones**; el balanceador HTTP reparte **peticiones** y puede entender el contexto de la aplicación.

---

## Bloque I (continuación) · Configuración y servidores de aplicaciones

### 7. ¿Cuáles son las tres categorías en las que se estructuran los módulos del servidor web Apache y qué función general cumple cada una de ellas?

> *¿Cuáles son las tres categorías en las que se estructuran los módulos del servidor web Apache y qué función general cumple cada una de ellas?*

**Respuesta.** Apache organiza sus módulos en tres categorías:

1. **Módulos base.** Proporcionan la funcionalidad esencial del servidor: el núcleo HTTP, la gestión de peticiones y respuestas, la configuración, los permisos y las directivas fundamentales. Sin ellos el servidor no funciona.
2. **Módulos multiproceso (MPM).** Gestionan los procesos e hilos que atienden las conexiones: escucha en los puertos, acepta peticiones y las distribuye. Los MPM habituales son `prefork`, `worker` y `event`. Su elección afecta al rendimiento y al consumo de memoria.
3. **Módulos adicionales.** Añaden funcionalidades opcionales: SSL/TLS (`mod_ssl`), reescritura de URL (`mod_rewrite`), proxy (`mod_proxy`), compresión (`mod_deflate`), autenticación LDAP (`mod_authnz_ldap`), ejecución de PHP (`mod_php`), etc. Se activan o desactivan según las necesidades del servidor.

Esta estructura modular permite ampliar o reducir capacidades sin reinstalar el servidor, lo que simplifica la administración y el ajuste de rendimiento.

---

### 8. ¿Por qué razón el proceso inicial de Apache requiere permisos de superusuario (root) al usar el puerto estándar HTTP y cómo gestiona después la atención a los clientes de forma segura?

> *¿Por qué razón el proceso inicial de Apache requiere permisos de superusuario (root) al usar el puerto estándar HTTP y cómo gestiona después la atención a los clientes de forma segura?*

**Respuesta.** Los puertos **inferiores a 1024** —entre ellos el 80 (HTTP) y el 443 (HTTPS)— son **puertos privilegiados** en los sistemas Unix/Linux. Solo el usuario `root` puede abrirlos. Por eso el proceso maestro de Apache se inicia como `root`: necesita enlazar el *socket* de escucha en el puerto 80/443 y abrir los archivos de registro.

Una vez realizadas esas tareas privilegiadas, Apache aplica el principio de **mínimo privilegio**: el proceso maestro conserva los privilegios necesarios para gestionar el servicio, pero los procesos hijos —los que realmente atienden las peticiones de los clientes— se ejecutan con un usuario sin privilegios, habitualmente `www-data`. Así, si un proceso hijo se ve comprometido, el atacante no obtiene directamente permisos de `root`. Además, Apache puede usar mecanismos como `suexec` para ejecutar scripts CGI con el usuario adecuado.

---

### 9. Indica y explica brevemente los tres modos de despliegue en que puede ejecutarse un contenedor de Servlets en relación con el servidor web.

> *Indica y explica brevemente los tres modos de despliegue en que puede ejecutarse un contenedor de Servlets en relación con el servidor web.*

**Respuesta.**

1. **Stand-alone (autónomo).** El contenedor de *servlets* —por ejemplo, Tomcat— actúa como servidor web y de aplicaciones al mismo tiempo. Es el modo por defecto y el más sencillo para desarrollo: Tomcat escucha directamente en el puerto 8080 y sirve tanto contenido estático como aplicaciones Java. Su limitación es que no aprovecha las ventajas de un servidor web especializado.
2. **Dentro de proceso (in-process).** El servidor web carga un *plugin* que abre una **JVM dentro de su propio proceso** y se comunica con ella mediante **JNI** (*Java Native Interface*). El rendimiento es bueno porque evita la comunicación entre procesos, pero la escalabilidad y la estabilidad son limitadas: un fallo de la JVM o del código nativo puede afectar al servidor web completo.
3. **Fuera de proceso (out-of-process).** El contenedor se ejecuta en una **JVM externa**, en un proceso separado, y el servidor web se comunica con él mediante **IPC**, normalmente sockets TCP/IP (HTTP o AJP). La latencia es algo mayor, pero se gana en escalabilidad, aislamiento y estabilidad: el servidor web y la aplicación pueden evolucionar y reiniciarse de forma independiente.

---

### 10. ¿Qué protocolo específico se emplea preferentemente para la comunicación interna entre Apache y Tomcat mediante el módulo proxy correspondiente, cuál es su puerto habitual y qué ventajas ofrece frente a HTTP simple?

> *¿Qué protocolo específico se emplea preferentemente para la comunicación interna entre Apache y Tomcat mediante el módulo proxy correspondiente, cuál es su puerto habitual y qué ventajas ofrece frente a HTTP simple?*

**Respuesta.** Se emplea **AJP** (*Apache JServ Protocol*), concretamente mediante el módulo `mod_proxy_ajp`. Su puerto habitual es el **8009**.

Frente a HTTP simple, AJP ofrece:

- **Formato binario**, más compacto que el texto de HTTP, lo que reduce el ancho de banda y el coste de procesamiento.
- **Conexiones TCP persistentes**, que evitan el coste de abrir y cerrar una conexión por petición.
- **Menor latencia y mayor rendimiento** en la comunicación interna entre el servidor web y el contenedor.
- **Transporte de información adicional** del contexto del servidor web: usuario remoto, atributos de SSL/TLS, nombre del servidor, etc., lo que facilita la integración.
- **Gestión de sesiones y balanceo** a través de `mod_proxy_balancer` y `BalancerMember`.

AJP está pensado para redes internas y de confianza; no debe exponerse directamente a Internet. En instalaciones actuales se recomienda restringir el conector AJP a `localhost` y protegerlo con un secreto compartido (`secret`), o utilizar HTTP interno si no se necesita AJP.

---

## Bloque II · Cuestiones teóricas de profundización e investigación

### 11. En el contexto de una arquitectura MVC orientada a la web, describe el flujo exacto de control que lleva a cabo un Servlet Controlador al recibir una petición hasta que se genera la vista final.

> *En el contexto de una arquitectura MVC orientada a la web, describe el flujo exacto de control que lleva a cabo un Servlet Controlador al recibir una petición hasta que se genera la vista final.*

**Respuesta.** El flujo típico es el siguiente:

1. **Llegada de la petición.** El navegador envía una petición HTTP al servidor; el contenedor de *servlets* la recibe y la enruta al *servlet* controlador configurado en `web.xml` o mediante anotaciones.
2. **Creación del contexto.** El contenedor crea o reutiliza los objetos `HttpServletRequest` y `HttpServletResponse` y llama al método correspondiente del controlador (`doGet`, `doPost` o `service`).
3. **Extracción y validación de parámetros.** El controlador lee parámetros, cabeceras, cookies y datos del formulario; valida la entrada y decide si la petición es correcta.
4. **Invocación del modelo.** El controlador llama a los servicios o JavaBeans de negocio, que a su vez acceden a la base de datos mediante DAOs. El modelo devuelve los datos o el resultado de la operación.
5. **Gestión del estado.** El controlador guarda los resultados en el ámbito adecuado: `request` para datos de la petición, `session` para datos del usuario o `application` para datos globales.
6. **Selección de la vista.** Según el resultado, el controlador elige la vista JSP o el recurso que debe presentarse. Puede usar un `RequestDispatcher`.
7. **Forward a la vista.** El controlador ejecuta `RequestDispatcher.forward(request, response)`. Es un **reenvío interno** en el servidor: la URL del navegador no cambia y la petición original sigue disponible para la JSP.
8. **Renderizado.** La JSP —o el motor de plantillas— utiliza los datos depositados en `request`/`session` para generar HTML, XML o JSON. La lógica de presentación debe ser mínima; el negocio ya se ha resuelto en el modelo.
9. **Respuesta al cliente.** El contenedor envía la respuesta HTTP generada al navegador, que la interpreta y muestra.

Si en lugar de `forward` se usara `sendRedirect`, el navegador recibiría una respuesta 302 y realizaría una **nueva petición**, perdiendo el ámbito `request`; por eso el controlador MVC suele emplear `forward` para la vista.

---

### 12. Compara el comportamiento del algoritmo de reparto Round Robin con un esquema basado en LRU (Least Recently Used) en un entorno de servidores web balanceados. ¿Qué problemática plantea LRU con peticiones concurrentes?

> *Compara el comportamiento del algoritmo de reparto Round Robin con un esquema basado en LRU (Least Recently Used) en un entorno de servidores web balanceados. ¿Qué problemática plantea LRU con peticiones concurrentes?*

**Respuesta.**

- **Round Robin.** Distribuye las peticiones de forma **circular y secuencial** entre los servidores: primera petición al servidor A, segunda al B, tercera al C, cuarta de nuevo al A, etc. Es sencillo, determinista y funciona bien cuando los servidores tienen capacidad similar y las peticiones son homogéneas. Su limitación es que **no tiene en cuenta la carga real** ni el tiempo de respuesta: si una petición es muy pesada, el servidor que la recibe puede quedar sobrecargado mientras los demás siguen recibiendo tráfico. Existen variantes ponderadas (*Weighted Round Robin*) que asignan más peticiones a los nodos con mayor capacidad.
- **LRU (*Least Recently Used*).** Selecciona el servidor que lleva **más tiempo sin recibir una petición**, con la idea de repartir el trabajo y aprovechar la localidad de caché. En la práctica, LRU se usa más en gestión de cachés que en balanceo de carga puro, porque no mide la carga actual ni las conexiones abiertas: un servidor puede haber recibido la última petición hace mucho tiempo y, aun así, estar ocupado con una tarea larga.

**Problemática de LRU con peticiones concurrentes.** Para aplicar LRU correctamente, el balanceador debe mantener un **estado compartido** con la marca de tiempo o el orden de última utilización de cada servidor. Cuando llegan varias peticiones a la vez, ese estado debe actualizarse de forma **atómica y sincronizada**:

- Si dos peticiones concurrentes leen el mismo estado antes de que se actualice, pueden seleccionar **el mismo servidor**, que recibe ambas cargas y se convierte en un punto caliente.
- Las actualizaciones concurrentes pueden producir **condiciones de carrera**, valores obsoletos o inconsistencias en el orden de utilización.
- La sincronización introduce **contención y latencia** en el propio balanceador, que se convierte en un cuello de botella.
- LRU tampoco contempla la **afinidad de sesión** ni el número de conexiones activas, por lo que puede romper la persistencia de sesión o desequilibrar cargas heterogéneas.

Por todo ello, en balanceo HTTP suelen preferirse algoritmos como *Least Connections*, *Weighted Least Connections*, *IP Hash* o *Least Response Time*, que miden carga real o mantienen afinidad de forma explícita.

---

### 13. ¿Qué papel cumple Java Native Interface (JNI) en la integración de componentes en el mismo espacio de direcciones y qué impacto potencial tiene sobre la estabilidad global del servidor web?

> *¿Qué papel cumple Java Native Interface (JNI) en la integración de componentes en el mismo espacio de direcciones y qué impacto potencial tiene sobre la estabilidad global del servidor web?*

**Respuesta.** **JNI** (*Java Native Interface*) es la interfaz que permite que código Java que se ejecuta en una JVM llame a bibliotecas nativas escritas en C/C++ —y viceversa— dentro del **mismo proceso y espacio de direcciones**. Se utiliza, por ejemplo, en el modo de despliegue **dentro de proceso**: un *plugin* del servidor web abre una JVM en su propio proceso y se comunica con ella mediante JNI, evitando la sobrecarga de la comunicación entre procesos.

Su ventaja es el **rendimiento**: no hay serialización ni paso de mensajes entre procesos; la llamada es directa. Sin embargo, el impacto sobre la estabilidad puede ser grave:

- El código nativo **no está sujeto a las comprobaciones de seguridad de la JVM**: puede acceder a memoria arbitraria, provocar *segmentation faults*, corromper el *heap* o filtrar recursos.
- Un fallo en la biblioteca nativa puede **tumbar toda la JVM y, con ella, el servidor web** que la aloja, ya que comparten proceso.
- Dificulta la **portabilidad**: la biblioteca nativa debe compilarse para cada plataforma y arquitectura.
- Complica la **depuración**, el *testing* y la actualización, y amplía la superficie de ataque.
- Puede provocar **fugas de memoria** y problemas de concurrencia difíciles de reproducir.

Por eso, los entornos de producción suelen preferir el modo **fuera de proceso** —JVM separada y comunicación por sockets/AJP—, que aísla los fallos y permite escalar y reiniciar la aplicación sin afectar al servidor web.

---

### 14. Explica el principio de funcionamiento de la replicación de sesión en un cluster de servidores de aplicaciones y analiza por qué puede convertirse en un cuello de botella para la escalabilidad del sistema.

> *Explica el principio de funcionamiento de la replicación de sesión en un cluster de servidores de aplicaciones y analiza por qué puede convertirse en un cuello de botella para la escalabilidad del sistema.*

**Respuesta.** La **replicación de sesión** consiste en que cada servidor del *cluster* comparte con los demás los datos de las sesiones de sus usuarios. Cuando un usuario crea o modifica una sesión —por ejemplo, un `HttpSession` en Java—, el servidor que lo atiende **serializa** los atributos y los envía a los demás nodos mediante multicast, TCP o un mecanismo de mensajería. Así, si el nodo original falla, otro nodo dispone de una copia actualizada y puede atender al usuario sin que este pierda la sesión.

Su principal ventaja es la **transparencia**: el usuario no percibe el cambio de servidor y no es necesario usar *sticky sessions*.

El problema es que el coste crece muy rápido con el número de nodos:

- Cada cambio de sesión debe enviarse a **todos los demás nodos**: con \(N\) servidores, se generan del orden de \(N \times (N-1)\) mensajes, un crecimiento **cuadrático** \(O(N^2)\).
- La **serialización y deserialización** consume CPU y memoria en cada nodo.
- Cada nodo almacena una **copia completa** de las sesiones de los demás, lo que multiplica el uso de memoria.
- La red de replicación puede saturarse y aumentar la **latencia** de las peticiones.
- Cuanto mayor es el *cluster*, más difícil es mantener la coherencia y más caro resulta el mecanismo.

Por ello, la replicación tiende a limitarse a *clusters* pequeños. En arquitecturas grandes se prefieren alternativas como:

- **Sticky sessions** para mantener al usuario en el mismo nodo.
- **Almacenamiento distribuido de sesiones** (Redis, Memcached), que centraliza el estado y evita replicarlo en todos los nodos.
- **Aplicaciones sin estado** (*stateless*), con tokens firmados como JWT o con el estado en el cliente.

---

## Fuentes consultadas

### Documentación del módulo

- `Teoria/DAW_Tema01_ArquitecturasWeb.md` — Arquitecturas web, LAMP/WISA, escalabilidad, balanceo, Apache/Tomcat, AJP, WAR.
- `Teoria/DAW_Tema02_ServidoresWeb.md` — Servidores web, estático/dinámico, HTTP/HTTPS, MIME, virtual hosts, módulos, SSL, autenticación, logs y despliegue.

### Documentación oficial y estándares

- Apache HTTP Server Documentation: <https://httpd.apache.org/docs/>
- Apache Module `mod_proxy_ajp`: <https://httpd.apache.org/docs/2.4/mod/mod_proxy_ajp.html>
- Apache Module `mod_proxy_balancer`: <https://httpd.apache.org/docs/2.4/mod/mod_proxy_balancer.html>
- Apache Tomcat Documentation: <https://tomcat.apache.org/tomcat-9.0-doc/>
- RFC 9110 — HTTP Semantics: <https://www.rfc-editor.org/rfc/rfc9110>
