# 📚 Sistema de Préstamo de Libros con Código QR

Un sistema moderno, rápido y escalable para la gestión de préstamos de libros en bibliotecas. Diseñado con una interfaz *premium* (Dark Mode, animaciones fluidas) y un backend robusto enfocado en la integridad de los datos.

## 🚀 Características Principales

- **Gestión Visual de Libros:** Listado de libros disponibles.
- **Generación de Códigos QR:** Asignación única de un código QR a cada libro para su identificación rápida.
- **Escaneo con Cámara Móvil:** Escáner integrado para que el usuario preste un libro escaneando el código directamente con su teléfono.
- **Arquitectura Limpia:** Construido usando **MVC**, **Inyección de Dependencias** y patrones como **Singleton**.

---

## 🛠 Tecnologías Utilizadas

- **Frontend:** HTML5, CSS3 (TailwindCSS para utilidades y diseño responsivo), JavaScript Vanilla (ES6+ orientado a componentes).
- **Backend:** PHP 8+ estructurado con Programación Orientada a Objetos.
- **Base de Datos:** MySQL (a través de PDO).
- **Librerías Externas:** Generador y Lector de Códigos QR.

---

## 💻 Instalación y Configuración (Entorno Local)

1. Clona este repositorio o descarga los archivos en tu carpeta de servidor local (ej. `C:\xampp\htdocs\HomeWorks\prueba`).
2. Enciende los servicios de **Apache** y **MySQL** desde el Panel de Control de XAMPP.
3. Ejecuta el archivo `seed.php` visitando `http://localhost/HomeWorks/prueba/seed.php` en tu navegador. Esto creará automáticamente la base de datos `library_qr_db`, las tablas necesarias y poblará algunos libros de prueba.
4. Visita `http://localhost/HomeWorks/prueba/public/` para ver la aplicación funcionando.

### 📱 ¿Cómo ver el proyecto en tu teléfono móvil?

Puedes probar el escáner de la cámara directamente desde tu teléfono:

1. Asegúrate de que tu computadora (XAMPP) y tu teléfono estén conectados a la **misma red Wi-Fi** (o que el teléfono le esté compartiendo datos a la PC).
2. Abre la terminal en tu computadora (CMD o PowerShell) y escribe `ipconfig` para descubrir tu Dirección IPv4 (ej. `192.168.100.182`).
3. En el navegador de tu teléfono, ingresa: `http://TU_IP/HomeWorks/prueba/public/`.
4. *Nota:* Si la página no carga en el móvil, asegúrate de permitir conexiones para "Apache HTTP Server" en el **Firewall de Windows** (redes Públicas y Privadas).

---

## 🧠 Lógica del Sistema (Backend y Arquitectura)

El sistema está diseñado bajo una arquitectura limpia basada en el patrón **MVC (Modelo-Vista-Controlador)**, apoyada por una capa de **Servicios** e inyección de dependencias. Cumple con principios de ingeniería de software como **SOLID** y **DRY** para garantizar que el código sea mantenible, escalable y robusto.

A continuación, se detalla cómo fluye la información y cómo opera la lógica en el backend.

### 1. Patrones y Arquitectura Principal

#### El Patrón Singleton (Base de Datos)
El sistema evita múltiples conexiones a la base de datos aplicando el patrón Singleton en la clase `Database` (`src/Core/Database.php`).
- Al llamar a `Database::getInstance()`, el sistema comprueba si ya existe una conexión PDO activa.
- Si no existe, la crea utilizando las credenciales definidas en `config/database.php`.
- Si ya existe, devuelve la conexión actual.
- **Ventaja (Principio DRY):** Se centraliza la conexión, evitando código repetitivo y saturación de conexiones en el servidor MySQL.

#### Capa de Controladores y Servicios
La arquitectura separa estrictamente el enrutamiento/control de flujo (Controladores) de la lógica de negocio profunda (Servicios).
- **Controladores:** Reciben las peticiones del frontend (API), limpian o validan superficialmente los datos y se los pasan a los servicios.
- **Servicios:** Ejecutan las reglas de negocio, realizan las transacciones en la base de datos y devuelven el resultado al controlador.

### 2. Flujo 1: Obtención de Libros Disponibles

Cuando el frontend solicita la lista de libros (por ejemplo, para mostrarlos en pantalla o generar sus códigos QR), ocurre el siguiente proceso:

1. **Endpoint (`public/api/get-books.php`):**
   - El archivo se ejecuta al recibir una petición HTTP GET.
   - Instancia la base de datos (`Database::getInstance()`).
   - Instancia el `BookController`, inyectándole la base de datos (Inyección de Dependencias).
   - Llama al método `getAvailableBooks()` del controlador y devuelve la respuesta en formato JSON.

2. **Controlador (`src/Controllers/BookController.php`):**
   - Ejecuta una consulta SQL: `SELECT id, title, author, qr_token FROM books WHERE status = 'available'`.
   - Recupera todos los libros que cumplen la condición.
   - Si la consulta es exitosa, empaqueta los datos en un array con el estado `['success' => true, 'data' => $books]`.
   - Si ocurre un error, atrapa la excepción y devuelve un mensaje de error.

### 3. Flujo 2: Escaneo de Código QR y Préstamo (Core del Negocio)

Este es el proceso más crítico del sistema. Ocurre cuando el usuario escanea un código QR con la cámara de su teléfono:

1. **Endpoint (`public/api/process-loan.php`):**
   - Recibe una petición HTTP POST desde el frontend (JS).
   - Lee el cuerpo de la petición (JSON) para extraer el campo `qr_code`.
   - Simula una sesión de usuario (actualmente asignando `$userId = 1`).
   - Instancia la base de datos, el `LoanService`, y luego el `LoanController`, pasando el servicio como dependencia.
   - Llama a `$controller->processScan()`.

2. **Controlador (`src/Controllers/LoanController.php`):**
   - Valida que el código QR no esté vacío. Si está vacío, rechaza la petición inmediatamente.
   - Delega la ejecución de la lógica pesada al método `processScan()` del servicio `LoanService`.
   - Dependiendo del booleano que devuelva el servicio (`true` o `false`), formatea la respuesta en JSON (`"Préstamo registrado exitosamente"` o `"Libro no disponible o inválido"`).

3. **Servicio y Transacciones (`src/Services/LoanService.php`):**
   Aquí es donde se aplica la lógica de negocio y las **Transacciones ACID**:
   - **Paso 1 (Validación):** Busca en la base de datos un libro que coincida con el `qr_token` recibido.
   - **Paso 2 (Verificación de Estado):** Verifica que el libro exista y que su estado actual sea `'available'` (disponible). Si ya está prestado, aborta el proceso y retorna `false`.
   - **Paso 3 (Transacción Segura):** Inicia una transacción en la base de datos (`$this->db->beginTransaction()`). Esto garantiza que los siguientes pasos se ejecuten *todos* o *ninguno*, evitando datos corruptos si hay un error a la mitad.
   - **Paso 4 (Registro de Préstamo):** Inserta un nuevo registro en la tabla `loans` asociando el ID del libro con el ID del usuario (`INSERT INTO loans ...`).
   - **Paso 5 (Actualización de Estado):** Actualiza el estado del libro en la tabla `books` a `'loaned'` (prestado), cumpliendo con el **Principio de Responsabilidad Única (SRP)**.
   - **Paso 6 (Commit/Rollback):** Si ambos pasos anteriores fueron exitosos, guarda los cambios permanentemente (`commit()`) y retorna `true`. Si cualquier consulta falla, deshace todos los cambios (`rollBack()`) y retorna `false`.

---

## 🗄 Resumen de la Estructura de Datos (Tablas)

- **`books`**: Almacena el catálogo. Campos clave: `id`, `title`, `qr_token` (identificador único del QR), `status` (puede ser 'available' o 'loaned').
- **`loans`**: Historial transaccional. Campos clave: `id`, `book_id`, `user_id`, y una marca de tiempo automática de cuándo ocurrió el préstamo.




