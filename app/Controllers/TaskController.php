<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use App\Models\TaskModel;

class TaskController extends BaseController
{
    /**
     * Instancia del modelo Task
     */
    protected $taskModel;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->taskModel = new TaskModel();
    }

    /**
     * Genera listado de tareas
     * 
     * @return  ResponseInterface
     */
    public function index(): ResponseInterface
    {
        $tasks = $this->taskModel->getAllTasks();

        return $this->response->setStatusCode(200)->setJson([
            'status' => 'success',
            'data' => $tasks,
            'message' => 'Lista de tareas'
        ]);
    }

    /**
     * Crear una tarea
     * 
     * @return  ResponseInterface
     */
    public function create(): ResponseInterface
    {
        $data = [
            'title' => $this->request->getVar('title'),
            'completed' => $this->request->getVar('completed') ?? false
        ];

        // Valida los datos
        if (!$this->taskModel->validate($data)) {
            return $this->response->setStatusCode(400)->setJson([
                'status' => 'error',
                'message' => 'datos inválidos',
                'errors' => $this->taskModel->errors(),
            ]);
        }

        $taskId = $this->taskModel->createTask($data);

        if (!$taskId) {
            return $this->response->setStatusCode(400)->setJson([
                'status' => 'error',
                'message' => "No se pudo crear tarea"
            ]);
        }

        $task = $this->taskModel->getTask($taskId);

        return $this->response->setStatusCode(200)->setJson([
            'status' => 'success',
            'data' => $task,
            'message' => 'Tarea creada exitosamente'
        ]);
    }

    public function show($id = null)
    {
        $model = new TaskModel();
        $task = $model->getTask($id);

        if (!$task) {
            return $this->response->setStatusCode(404)->setJson([
                'status' => 'error',
                'message' => 'Tarea no encontrada'
            ]);
        }

        return $this->response->setStatusCode(200)->setJson([
            'status' => 'success',
            'data' => $task,
            'message' => 'Task retrieved successfully'
        ]);
    }

    /**
     * Actualiza una tarea
     * 
     * @param   int $id
     * @return  ResponseInterface
     */
    public function update($id = null): ResponseInterface
    {
        // Verifica si tarea existe
        $existingTask = $this->taskModel->getTask($id);

        if (!$existingTask) {
            return $this->response->setStatusCode(404)->setJson([
                'status' => 'error',
                'message' => 'Tarea no encontrada'
            ]);
        }

        $data = [
            'title' => $this->request->getVar('title'),
            'completed' => $this->request->getVar('completed')
        ];

        $data = array_filter($data, function ($value) {
            return $value !== null && $value !== '';
        });

        if (empty($data)) {
            return $this->response->setStatusCode(400)->setJson([
                'status' => 'error',
                'message' => 'No existen datos para actualizar'
            ]);
        }

        // Valida los datos
        if (!$this->taskModel->validate($data)) {
            return $this->response->setStatusCode(400)->setJson([
                'status' => 'error',
                'message' => 'Datos inválidos',
                "errors" => $this->taskModel->errors(),
            ]);
        }

        $updated = $this->taskModel->updateTask($id, $data);

        if (!$updated) {
            return $this->response->setStatusCode(400)->setJson([
                'status' => 'error',
                'message' => 'Problema al intentar actualizar tarea en la base datos',
                "errors" => $this->taskModel->errors(),
            ]);
        }

        $task = $this->taskModel->getTask($id);

        return $this->response->setStatusCode(200)->setJson([
            'status' => 'success',
            'data' => $task,
            'message' => 'Tarea actualizada exitosamente'
        ]);
    }

    /**
     * Cambiar estado de tarea
     * 
     * @param   int   $id
     * @return  ResponseInterface
     */
    public function toggle($id = null): ResponseInterface
    {
        // Verificar si existe tarea
        $task = $this->taskModel->getTask($id);

        if (!$task) {
            return $this->response->setStatusCode(404)->setJson([
                'status' => 'error',
                'message' => 'Tarea no encontrada',
            ]);
        }

        $updated = $this->taskModel->toggleTask($id);

        if (!$updated) {
            return $this->response->setStatusCode(400)->setJson([
                'status' => 'error',
                'message' => 'Error en el cambio de estado tarea',
            ]);
        }

        $updatedTask = $this->taskModel->getTask($id);

        return $this->response->setStatusCode(200)->setJson([
            'status' => 'success',
            'data' => $updatedTask,
            'message' => 'Estado de tarea actualizado exitosamente'
        ]);
    }

    /**
     * Eliminar tarea
     * 
     * @param   int   $id
     * @return  ResponseInterface
     */
    public function delete($id = null): ResponseInterface
    {
        // Verificar si existe la tarea
        $task = $this->taskModel->getTask($id);

        if (!$task) {
            return $this->response->setStatusCode(404)->setJson([
                'status' => 'error',
                'message' => 'Tarea no encontrada',
            ]);
        }

        $deleted = $this->taskModel->deleteTask($id);

        if (!$deleted) {
            return $this->response->setStatusCode(400)->setJson([
                'status' => 'error',
                'message' => 'No fue posible eliminar la tarea',
            ]);
        }

        return $this->response->setStatusCode(200)->setJson([
            'status' => 'success',
            'message' => 'Tarea eliminada exitosamente'
        ]);
    }
}
