<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

# Sistema de Encuesta para Empresas de Transporte

Aplicación web para la recolección de datos operativos, equipamiento y estrategias comerciales de empresas de transporte de pasajeros. El sistema permite a las empresas registrar su información a través de un formulario wizard multi-paso, y al personal administrativo visualizar estadísticas agregadas en un dashboard con gráficos y exportar los datos a Excel.

Actualmente es utilizada por el **Ministerio del Poder Popular para el Transporte (MPPT)** para el levantamiento de información sobre sistemas de cobro electrónico **SUVE Superficial**, pero la plataforma está diseñada para adaptarse a cualquier contexto de recolección de datos del sector transporte.

---

## Tecnologías

### Backend

| Tecnología | Versión |
|---|---|
| PHP | ^8.2 |
| Laravel | ^12.0 |
| Base de datos | PostgreSQL / SQLite |
| PhpSpreadsheet | ^5.7 |
| Autenticación | Sesiones con login personalizado por nombre de usuario |

### Frontend

| Tecnología | Versión | Uso |
|---|---|---|
| Bootstrap | 5.3.3 | Estilos base y componentes UI |
| Tailwind CSS | ^4.0 | Utilidades de diseño vía Vite |
| Alpine.js | ^3.15.12 | Interactividad del wizard y dashboard |
| Chart.js | 4.4.7 | Gráficos del dashboard |
| Vite | ^7.0 | Build tool |
| Axios | ^1.11 | Peticiones HTTP |

---

## Arquitectura

El proyecto sigue una **arquitectura en capas** con los siguientes patrones:

- **Service Layer + Contracts**: La lógica de negocio (estadísticas, exportación) está encapsulada en servicios que implementan interfaces (`StatisticsServiceInterface`, `ExportServiceInterface`). Los controladores reciben estos servicios por inyección de dependencias, registrada en `AppServiceProvider`.

- **Form Request Validation**: Las validaciones del formulario principal se centralizan en `GuardarEmpresaPasajeRequest`, que incluye reglas personalizadas para el formato del RIF venezolano, validación de anidados (rutas y equipos), y unicidad de estados por empresa.

- **Autenticación personalizada**: El login se realiza contra el campo `name` (no email), con sesiones nativas de Laravel.

- **Sin API**: La aplicación es completamente server-rendered con Blade. No expone rutas API.

---

## Funcionalidades

### 1. Formulario wizard de 6 pasos (`/`)

Formulario progresivo impulsado por Alpine.js que recolecta la información sin recargas de página. Cada paso es un componente Blade que se muestra/oculta según el estado de `x-data`.

| Paso | Contenido |
|---|---|
| 1. Datos de la empresa | Nombre, RIF, nombre comercial, contacto, teléfono, correo, estados de operación |
| 2. Datos operativos por estado | Líneas afiliadas, unidades de transporte, pasajeros diarios, métodos de pago (QR/Bluetooth/NFC), rutas (nombre, origen, destino) |
| 3. Inventario de equipos | Equipos de cobro (marca, modelo, serie, ID interno). Lista dinámica agregable |
| 4. Propuesta de comunicación | Estrategias de comunicación y comerciales |
| 5. Seguridad operacional | Recomendaciones para proteger el sistema contra fraudes |
| 6. Revisión y envío | Resumen de todos los datos antes de enviar |

**Manejo de estado**: Alpine.js mantiene un objeto `formData` con todos los campos. Al enviar, se realiza un único `POST` a `/empresas-pasajes` con toda la data. Las validaciones del lado del servidor devuelven errores por campo que Alpine.js muestra in-place.

**Navegación**: Componentes `wizard/step.blade.php`, `wizard/progress.blade.php` (barra de progreso con puntos) y `wizard/navigation.blade.php` (botones Anterior/Siguiente/Enviar).

### 2. Dashboard administrativo (`/resultados`)

Accesible tras autenticación. Muestra:

- **4 tarjetas de resumen**: Total empresas registradas, registros por estado, unidades de transporte, equipos de cobro.
- **3 pestañas con gráficos Chart.js**:
  - **Cobertura**: Distribución de empresas por estado (gráfico de barras).
  - **Operaciones**: Unidades de transporte y pasajeros diarios por estado (barras agrupadas).
  - **Métodos de pago**: Adopción de QR, Bluetooth y NFC por estado (barras apiladas o agrupadas).
- **Tabla de registros recientes**: Lista con las últimas empresas registradas.

Los datos son consultados a través de `StatisticsService`, que ejecuta consultas agregadas con Eloquent (`withCount`, `groupBy`, `selectRaw`).

### 3. Exportación a Excel (`/exportar/excel`)

Genera un archivo `.xlsx` con **23 columnas** que incluyen: datos generales de la empresa, datos operativos por estado, rutas, equipos, estrategias, seguridad y fecha de registro. Utiliza **PhpSpreadsheet** con formato de celdas (negritas, bordes, colores, ajuste de texto) y auto-sizing de columnas.

---

## Modelo de datos

```
encuesta_empresas
  ├── hasMany → empresa_estados
  │               └── hasMany → rutas
  └── hasMany → equipos_cobro
```

| Tabla | Propósito |
|---|---|
| `encuesta_empresas` | Datos generales de la empresa + estrategias + seguridad |
| `empresa_estados` | Datos operativos por estado (unidades, pasajeros, métodos de pago) |
| `rutas` | Rutas operadas por la empresa en cada estado (nombre/código, origen, destino) |
| `equipos_cobro` | Inventario de equipos de cobro (marca, modelo, serie, ID interno) |
| `users` | Usuarios administradores (login por nombre) |

---

## Requisitos previos

- PHP ^8.2 con extensiones: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML, PDO_PgSQL o PDO_SQLite
- Composer
- Node.js + pnpm (o npm)
- PostgreSQL (o SQLite para desarrollo local)

---

## Instalación

```bash
# 1. Clonar el repositorio
git clone <url-del-repositorio> formulario-empresas
cd formulario-empresas

# 2. Instalar dependencias de PHP
composer install

# 3. Crear archivo de entorno
cp .env.example .env

# 4. Generar clave de la aplicación
php artisan key:generate

# 5. Configurar la base de datos en .env
#    Editar: DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 6. Ejecutar migraciones
php artisan migrate

# 7. Sembrar usuario administrador
php artisan db:seed --class=UserSeeder

# 8. Instalar dependencias de JavaScript
pnpm install
# o: npm install

# 9. Compilar assets frontend
pnpm run build
# o: npm run build

# 10. Iniciar servidor de desarrollo
php artisan serve
```

---

## Comandos útiles

| Comando | Descripción |
|---|---|
| `composer setup` | Ejecuta instalación, migraciones, seeding y build automáticamente |
| `composer dev` | Inicia servidor, queue worker, logs y Vite en paralelo |
| `php artisan migrate:fresh` | Reinicia la base de datos completa |
| `php artisan queue:listen` | Procesa jobs en cola |
| `pnpm run dev` | Inicia Vite en modo desarrollo con HMR |

---

## Credenciales por defecto (admin)

- **Usuario**: `admin`
- **Correo**: `admin@transporte.gob.ve`
- **Contraseña**: `123456`

---

## Rutas

| Método | URI | Descripción | Auth |
|---|---|---|---|
| GET | `/` | Formulario de registro (wizard) | No |
| POST | `/empresas-pasajes` | Guardar encuesta | No |
| GET | `/login` | Página de inicio de sesión | No |
| POST | `/login` | Iniciar sesión | No |
| POST | `/logout` | Cerrar sesión | Sí |
| GET | `/resultados` | Dashboard con estadísticas | Sí |
| GET | `/exportar/excel` | Descargar Excel con todos los datos | Sí |

---

## Licencia

Este proyecto es software de código abierto licenciado bajo [MIT license](https://opensource.org/licenses/MIT).
