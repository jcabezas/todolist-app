# Mi Lista de Tareas

Una aplicación web completa para gestión de tareas (ToDo List) construida con CodeIgniter 4, PostgreSQL y Docker.

## 🚀 Características

- **Backend API RESTful** con CodeIgniter 4 y PHP 8.4
- **Frontend moderno** con HTML5, CSS3 y JavaScript vanilla
- **Base de datos PostgreSQL** para almacenamiento persistente
- **Containerización completa** con Docker y Docker Compose
- **Pruebas unitarias** completas con PHPUnit
- **Interfaz responsive** y moderna

## 🛠️ Tecnologías Utilizadas

- **Backend**: CodeIgniter 4, PHP 8.4
- **Frontend**: HTML5, CSS3, JavaScript ES6+
- **Base de Datos**: PostgreSQL 15
- **Containerización**: Docker, Docker Compose
- **Testing**: PHPUnit
- **Servidor Web**: Apache

## 📁 Estructura del Proyecto

```
todolist-app/
├── app/
│   ├── Controllers/
│   │   ├── Home.php
│   │   └── TasksController.php
│   ├── Models/
│   │   └── TaskModel.php
│   ├── Views/
│   │   └── tasks/
│   │       └── index.php
│   ├── Config/
│   │   ├── Routes.php
│   │   └── Filters.php
│   └── Filters/
│       └── CORS.php
├── tests/
│   ├── unit/
│   │   ├── TaskModelTest.php
│   │   └── TasksControllerTest.php
│   └── _support/
│       └── Database/
├── database/
│   └── init.sql
├── docker/
│   └── apache.conf
├── docker-compose.yml
├── Dockerfile
└── README.md
```

## 🚦 Instalación y Configuración

### Prerrequisitos

- Docker
- Docker Compose

### Pasos de instalación

1. **Clonar el repositorio**
   ```bash
   git clone https://github.com/jcabezas/todolist-app
   cd todolist-app
   ```

2. **Construir y levantar los contenedores**
   ```bash
   docker-compose up -d --build
   ```

3. **Acceder a la aplicación**
   - Frontend: http://localhost:8080
   - Base de datos PostgreSQL: localhost:5432

4. **Verificar la instalación**
   La aplicación debería estar funcionando con algunos datos de ejemplo.

## 📊 API Endpoints

### Tareas (Tasks)

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/tasks` | Obtener todas las tareas |
| GET | `/tasks/{id}` | Obtener una tarea específica |
| POST | `/tasks` | Crear nueva tarea |
| PUT | `/tasks/{id}` | Actualizar tarea existente |
| DELETE | `/tasks/{id}` | Eliminar tarea |
| PUT | `/tasks/{id}/toggle` | Cambiar estado de completado |

### Ejemplos de uso

**Crear una tarea:**
```bash
curl -X POST http://localhost:8080/tasks \
  -H "Content-Type: application/json" \
  -d '{"title": "Nueva tarea", "completed": false}'
```

**Obtener todas las tareas:**
```bash
curl http://localhost:8080/tasks
```

**Actualizar una tarea:**
```bash
curl -X PUT http://localhost:8080/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{"title": "Tarea actualizada", "completed": true}'
```

## 🧪 Pruebas

### Ejecutar todas las pruebas

```bash
docker exec -it todolist_app ./vendor/bin/phpunit --no-coverage
```

### Ejecutar pruebas específicas

```bash
# Pruebas del modelo
docker exec -it todolist_app ./vendor/bin/phpunit tests/unit/TaskModelTest.php --no-coverage

# Pruebas del controlador  
docker exec -it todolist_app ./vendor/bin/phpunit tests/unit/TasksControllerTest.php --no-coverage
```


## 🗄️ Base de Datos

### Esquema de la tabla `tasks`

```sql
CREATE TABLE tasks (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    completed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Conexión a la base de datos

```bash
# Conectar a PostgreSQL
docker exec -it todolist_db psql -U postgres -d todolist
```

## 🎨 Funcionalidades del Frontend

- ✅ **Lista de tareas** con estado visual (completada/pendiente)
- ✅ **Agregar nuevas tareas** mediante formulario
- ✅ **Editar tareas existentes** haciendo clic en el título
- ✅ **Eliminar tareas** con confirmación
- ✅ **Marcar/desmarcar como completadas** con checkbox
- ✅ **Estadísticas en tiempo real** (total, pendientes, completadas)
- ✅ **Interfaz responsive** para móviles y desktop
- ✅ **Animaciones y transiciones** suaves
- ✅ **Manejo de errores** con mensajes informativos


## 🔧 Desarrollo

### Estructura de archivos importantes

- **`app/Controllers/TaskController.php`**: Controlador API RESTful
- **`app/Models/TaskModel.php`**: Modelo de datos con validaciones
- **`app/Views/tasks/index.php`**: Frontend completo de la aplicación
- **`app/Config/Routes.php`**: Definición de rutas

### Personalización

1. **Estilos**: Modificar CSS en `public/assets/css/styles.css`
2. **Validaciones**: Ajustar reglas en `app/Models/TaskModel.php`
3. **Rutas**: Agregar nuevas rutas en `app/Config/Routes.php`
4. **Base de datos**: Modificar `database/init.sql` para datos iniciales

## Ramas

El proyecto gestiona las rama `master` y `dev`, para ambiente producción y desarrollo, respectivamente.
