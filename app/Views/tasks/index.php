<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Lista de Tareas</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/styles.css'); ?>">
</head>

<body>
    <div class="container">
        <h1>📝 Mi Lista de Tareas</h1>

        <div class="stats">
            <div class="stat">
                <div class="stat-number" id="total-tasks">0</div>
                <div class="stat-label">Total</div>
            </div>
            <div class="stat">
                <div class="stat-number" id="pending-tasks">0</div>
                <div class="stat-label">Pendientes</div>
            </div>
            <div class="stat">
                <div class="stat-number" id="completed-tasks">0</div>
                <div class="stat-label">Completadas</div>
            </div>
        </div>

        <!-- Formulario tareas -->
        <form class="add-task-form" id="add-task-form">
            <input type="text"
                class="task-input"
                id="new-task-title"
                placeholder="Añade una nueva tarea..."
                required
                autocomplete="off">
            <button type="submit" class="btn btn-primary">
                Agregar Tarea
            </button>
        </form>

        <div id="messages"></div>

        <div id="loading" class="loading" style="display: none;">
            Cargando tareas...
        </div>

        <ul class="task-list" id="tasks-list"></ul>

        <div id="empty-state" class="empty-state" style="display: none;">
            <h3>¡No hay tareas!</h3>
            <p>Comienza agregando tu primera tarea arriba.</p>
        </div>
    </div>

    <script src="<?php echo base_url('assets/js/main.js'); ?>"></script>
</body>

</html>