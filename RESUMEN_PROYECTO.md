# Diagnóstico de Salas Situacionales - MPPT

## Proyecto
Aplicación Laravel 12 para el Ministerio del Poder Popular para el Transporte (MPPT).  
Formulario de diagnóstico de transporte con dashboard de visualización y exportación de datos.

## Servidor
- **IP:** 172.31.90.126
- **Usuario:** usuario
- **Clave:** 123456
- **Servidor PHP:** `php artisan serve --host=172.31.90.126 --port=8000 --no-reload`
- **Workers:** 4 (configurado en `.env` con `PHP_CLI_SERVER_WORKERS=4`)
- **Base de datos:** PostgreSQL (`encuesta_diagnostico`) via `.env`

## Credenciales de Acceso
- **Usuario:** mppt
- **Correo:** mppt@transporte.gob.ve
- **Clave:** Mppt.2026
- (Creado via `database/seeders/UserSeeder.php`)

## Rutas del Sistema

| Ruta | Método | Middleware | Propósito |
|------|--------|------------|-----------|
| `/` | GET | - | Formulario público de diagnóstico |
| `/diagnostico` | POST | - | Guardar formulario |
| `/login` | GET/POST | - | Login (username + password) |
| `/logout` | POST | - | Cerrar sesión (redirige a /login) |
| `/resultados` | GET | auth | Dashboard con 18 charts en tabs |
| `/exportar/csv` | GET | auth | Descargar CSV con todos los datos |
| `/api/dashboard/poll` | GET | auth | Endpoint JSON para polling del dashboard |

## Arquitectura (SOLID)

### Capa de Servicios (`app/Services/`)
```
Contracts/
├── StatisticsServiceInterface.php   - Contrato para estadísticas
├── ExportServiceInterface.php       - Contrato para exportación
StatisticsService.php               - 19 consultas agregadas para el dashboard
ExportService.php                   - Generación de CSV (59 columnas)
```

### Controladores (`app/Http/Controllers/`)
```
Auth/
├── LoginController.php             - showLoginForm(), login(), logout()
ExportarController.php              - csv() (exportación)
ResultadosController.php            - index() (dashboard view)
SseController.php                   - poll() (endpoint JSON)
TransportDiagnosticFormController.php - create(), store() (formulario)
```

### Modelos (`app/Models/`)
- `TransportDiagnosticForm.php` - 60+ campos del formulario
- `Entity.php` - Entidades de transporte
- `User.php` - Usuarios del sistema

### Vistas (`resources/views/`)
```
auth/
├── login.blade.php                 - Login con toggle de contraseña
layouts/
├── app.blade.php                   - Layout principal (header + footer)
resultados/
├── index.blade.php                 - Dashboard con 18 charts + tabla
errors/
├── 404.blade.php                   - Página de error personalizada
diagnostic/
├── create.blade.php                - Wizard de 9 pasos con Alpine.js
```

## Dashboard
- **18 gráficos** organizados en 7 tabs (Bootstrap nav-tabs)
- **Secciones:** General (4), Gestión (3), Indicadores (2), Tecnología (4), Interoperabilidad (2), Talento (3), Gobernanza (1)
- **Polling cada 15s** con `AbortController` + `destroy()` cleanup
- **Hash comparativo** para solo re-renderizar si hay datos nuevos
- **4 tarjetas de resumen** siempre visibles arriba
- **Botón "Descargar CSV"** en el header del dashboard
- **Chart resize** automático al cambiar de tab via `shown.bs.tab`

## Historial de Cambios (Resumen)
1. Creación de login manual con autenticación por nombre de usuario
2. Implementación de middleware `auth` para rutas protegidas
3. Seeder para usuario root (mppt / Mppt.2026)
4. Dashboard con Chart.js (inicialmente 6 charts con SSE)
5. Migración de SSE a polling (solución a bloqueo de workers)
6. Eliminación de página /exportar, CSV desde botón en dashboard
7. Menú dropdown en header → botón de cerrar sesión
8. Login: eliminado checkbox Recordarme, simplificado botón de envío
9. Polling optimizado con AbortController + destroy() + hash
10. Expansión a 18 charts en 7 secciones con Bootstrap tabs
11. Vista 404 personalizada
12. Corrección de tooltips (ctx.parsed.y)
13. Eliminado menú de navegación del header

## Comandos Útiles
```bash
# Iniciar servidor
php artisan serve --host=172.31.90.126 --port=8000 --no-reload

# Ejecutar seeders
php artisan db:seed

# Ver rutas
php artisan route:list

# Tinker (consola interactiva)
php artisan tinker
```
