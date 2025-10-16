# CRUD PHP + MySQL con PDO

Esquema de lógica archivos:
![alt text](src/image.png)
Cada uno de los archivos se encarga de una parte de la lógica de negocio. La dinámica es así: la información se muestra en los archivos, como por ejemplo index. Al hacer click en algun usuario en su botón editar esta información se pasa a traves de un método (casi siempre POST) mediante un form a un último archivo que se encarga de su modificación en la base de datos.

---

### Include

En varias secciones del proyecto hacemos uso de módulos como en otros lenguajes, python, js, etc. en php podemos insertar diferentes archivos y hacemos uso de la siguiente sintaxis:

```php
<?php include "nav.php" ?>
```

Esto lo que hace es traer toda la data que contenga ese archivo. En este caso es solo HTML, pero nos sirve para tener un código más limpio trayendo módulos comunes entre archivos (nav, headers, footer, etc.)

---

### Require

En este caso entre require e include no hay diferencias en lo que hacen (víncular otro archivo _modulo_) pero sí en los errores que retornan. En nuestro caso lo usamos para traer el módulo que posee la conexión a la base de datos.

```php
<?php
    require "conexion.php"
?>
```

---

### Superglobales `$_POST y $_GET`

Las superglobales son variables que accedemos entre archivos; estas nos permiten compartir información del servidor entre los archivos php. Nosotros hacemos uso de $\_POST que guarda la información enviada de un formulario hacia el destino _action_.

![alt text](src/formPost.png)
En este ejemplo toda la data del formulario, datos de usuario, viajan en en la superglobal POST hacia el otro archivo que se encarga del guardado en la db.

#### `$_GET`

Get lo utilizamos para obtener la data que proviene en las URL como query params. Por ejemplo cuando queremos eliminar un usuario hacemos una redirección a `eliminar.php?id=3`. Este valor es posible obtenerlo en el otro archivo gracias a la superglobal $\_GET.

![alt text](src/eliminar.png)
