# sistopweb — Sistema de Gestión para Óptica

## Descripción del Proyecto

Aplicación web para gestión de una óptica. Permite administrar clientes (usuarios), recetas oftalmológicas, productos (lentes, anteojos), obras sociales, profesionales y configuración de la óptica.

## Stack Tecnológico

- **Backend:** Laravel 5.5 (PHP ≥7.0)
- **Frontend:** Blade templates, webpack (laravel-mix)
- **ORM:** Eloquent
- **Base de datos:** MySQL/compatible (via Laravel)
- **Autenticación:** Laravel Auth middleware

## Estructura del Proyecto

```
app/                   # Modelos y lógica de negocio
  Http/Controllers/    # Controllers: Administracion, Index, Login, ObraSocial, Receta, Usuario
  *.php                # Modelos: Usuario, Receta, ObraSocial, Optica, Anteojo, Lente*, etc.
resources/views/       # Blade templates
  administracion/      # Vistas de administración
  receta/              # Vistas de recetas
  usuario/             # Vistas de clientes
  layout/              # Layout base
routes/web.php         # Todas las rutas web
database/              # Migraciones y seeds
.planning/             # Documentación GSD del proyecto
```

## Dominio

- **Óptica** (`Optica`): entidad raíz, todo está prefijado con `{optica_id}`
- **Usuario/Cliente** (`Usuario`): clientes de la óptica
- **Receta** (`Receta`, `RecetaLente`): prescripciones oftalmológicas
- **Producto** (`Producto`): productos (anteojos, lentes)
- **Anteojo** (`Anteojo`): tipo de producto específico (cerca/lejos, nuevo/viejo)
- **Lentes** (`LenteOftalmologo`, `LentePrueba`): lentes específicos
- **ObraSocial** (`ObraSocial`): obra social del cliente
- **Profesional** (`Profesional`): oftalmólogos/ópticos
- **Administrador** (`Administrador`): usuarios admin de la óptica
- **Catálogos:** `Color`, `MaterialLente`, `Tratamiento`, `TipoLente`, `TipoCristal`, `TipoColor`, `TipoProducto`, `Perfil`

## Comandos Útiles

```bash
# Instalar dependencias PHP
composer install

# Instalar dependencias JS
npm install

# Compilar assets
npm run dev

# Servidor de desarrollo
php artisan serve

# Tests
./vendor/bin/phpunit
```

## Rutas Principales

- `GET /login` — Pantalla de login
- `GET /{optica_id}/` — Dashboard principal
- `GET /{optica_id}/cliente` — Listado de clientes
- `GET /{optica_id}/cliente/{id}/receta/{producto_id}` — Ver receta de cliente
- `GET /{optica_id}/administracion` — Panel de administración

## Convenciones

- Código en español (variables, métodos, vistas)
- Rutas REST con prefijo `{optica_id}` para multi-tenant
- Controladores delgados, lógica en modelos Eloquent
- Blade para templating, sin frameworks JS pesados

## GSD — Comandos Disponibles

Este proyecto está configurado con [Get Shit Done](https://github.com/gsd-build/get-shit-done) para desarrollo asistido por IA.

| Comando | Descripción |
|---------|-------------|
| `/gsd:new-project` | Inicializar proyecto con contexto completo |
| `/gsd:discuss-phase <n>` | Capturar decisiones antes de planear |
| `/gsd:plan-phase <n>` | Crear plan detallado para una fase |
| `/gsd:execute-phase <n>` | Ejecutar planes en paralelo |
| `/gsd:verify-work <n>` | Verificar trabajo completado |
| `/gsd:quick` | Tarea rápida con commits atómicos |
| `/gsd:progress` | Ver estado del proyecto |
| `/gsd:pause-work` | Pausar y crear handoff de contexto |
| `/gsd:resume-work` | Retomar trabajo de sesión anterior |
| `/gsd:health` | Diagnosticar estado del directorio `.planning/` |
| `/gsd:help` | Ver todos los comandos disponibles |
