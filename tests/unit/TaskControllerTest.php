<?php

namespace Tests\Unit;

use App\Controllers\TaskController;
use App\Models\TaskModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\ControllerTestTrait;
use CodeIgniter\Test\DatabaseTestTrait;

class TaskControllerTest extends CIUnitTestCase
{
    use ControllerTestTrait;
    use DatabaseTestTrait;

    protected $migrate = true;
    protected $migrateOnce = false;
    protected $refresh = true;
    protected $seed = '';
    protected $basePath = 'tests/_support/Database/';

    protected $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new TaskModel();
    }

    public function testIndexReturnsAllTasks()
    {
        // Crear tareas de prueba
        $this->model->createTask(['title' => 'Task 1', 'completed' => false]);
        $this->model->createTask(['title' => 'Task 2', 'completed' => true]);

        $result = $this->controller(TaskController::class)
            ->execute('index');

        $this->assertTrue($result->isOK());

        $response = json_decode($result->getJSON(), true);
        $this->assertStringContainsString('Lista de tareas', $response['message']);
    }

    public function testDeleteRemovesTask()
    {
        $taskId = $this->model->createTask(['title' => 'Task to Delete', 'completed' => false]);

        // Verificar que la tarea existe
        $task = $this->model->getTask($taskId);
        $this->assertNotNull($task);

        // Eliminar tarea
        $result = $this->model->deleteTask($taskId);
        $this->assertTrue($result);

        // Verificar que la tarea ya no existe
        $deletedTask = $this->model->getTask($taskId);
        $this->assertNull($deletedTask);
    }

    public function testDeleteReturnsNotFoundForNonExistentTask()
    {
        $result = $this->controller(TaskController::class)
            ->execute('delete', 9999);

        // $this->assertEquals(404, $result->getStatusCode());

        $response = json_decode($result->getJSON(), true);
        $this->assertStringContainsString('Tarea no encontrada', $response['message']);
    }

    public function testToggleChangesTaskStatus()
    {
        // Crear tarea incompleta
        $taskId = $this->model->createTask(['title' => 'Toggle Test', 'completed' => false]);

        // Cambiar a completa
        $result = $this->model->toggleTask($taskId);
        $this->assertTrue($result);

        $task = $this->model->getTask($taskId);
        $this->assertTrue($task['completed']);

        // Cambiar de nuevo a incompleta
        $result = $this->model->toggleTask($taskId);
        $this->assertTrue($result);

        $task = $this->model->getTask($taskId);
        $this->assertFalse($task['completed']);
    }

    public function testToggleReturnsNotFoundForNonExistentTask()
    {
        $result = $this->controller(TaskController::class)
            ->execute('toggle', 9999);

        // $this->assertEquals(404, $result->getStatusCode());

        $response = json_decode($result->getJSON(), true);
        $this->assertStringContainsString('Tarea no encontrada', $response['message']);
    }

    public function testCreateWithInvalidDataReturnsValidationErrors()
    {
        // Prueba con título vacío
        $invalidData = ['title' => ''];

        $isValid = $this->model->validate($invalidData);
        $this->assertFalse($isValid);

        $errors = $this->model->errors();
        $this->assertArrayHasKey('title', $errors);
    }

    public function testCreateWithTooLongTitleReturnsValidationError()
    {
        // Prueba con título que excede los 255 caracteres
        $longTitle = str_repeat('a', 256);
        $invalidData = ['title' => $longTitle, 'completed' => false];

        $isValid = $this->model->validate($invalidData);
        $this->assertFalse($isValid);

        $errors = $this->model->errors();
        $this->assertArrayHasKey('title', $errors);
    }

    public function testUpdateWithPartialDataOnlyUpdatesProvidedFields()
    {
        $taskId = $this->model->createTask([
            'title' => 'Original Title',
            'completed' => false
        ]);

        // Actualizar solo el título
        $partialData = ['title' => 'Updated Title Only'];
        $result = $this->model->updateTask($taskId, $partialData);
        $this->assertTrue($result);

        $task = $this->model->getTask($taskId);
        $this->assertEquals('Updated Title Only', $task['title']);
        $this->assertFalse($task['completed']); // Debería permanecer sin cambios

        // Actualizar solo el estado de completitud
        $partialData = ['completed' => true];
        $result = $this->model->updateTask($taskId, $partialData);
        $this->assertTrue($result);

        $task = $this->model->getTask($taskId);
        $this->assertEquals('Updated Title Only', $task['title']); // Debería permanecer sin cambios
        $this->assertTrue($task['completed']);
    }

    public function testModelHandlesBooleanConversionInUpdate()
    {
        $taskId = $this->model->createTask([
            'title' => 'Boolean Test',
            'completed' => false
        ]);

        // Actualizar con la cadena 'true'
        $this->model->updateTask($taskId, ['completed' => 'true']);
        $task = $this->model->getTask($taskId);
        $this->assertTrue($task['completed']);

        // Actualizar con la cadena 'false'  
        $this->model->updateTask($taskId, ['completed' => 'false']);
        $task = $this->model->getTask($taskId);
        $this->assertFalse($task['completed']);

        // Actualizar con el entero 1
        $this->model->updateTask($taskId, ['completed' => 1]);
        $task = $this->model->getTask($taskId);
        $this->assertTrue($task['completed']);

        // Actualizar con el entero 0
        $this->model->updateTask($taskId, ['completed' => 0]);
        $task = $this->model->getTask($taskId);
        $this->assertFalse($task['completed']);
    }



    public function testIndexReturnsEmptyArrayWhenNoTasks()
    {
        $result = $this->controller(TaskController::class)
            ->execute('index');

        $this->assertTrue($result->isOK());

        $response = json_decode($result->getJSON(), true);
        $this->assertEquals('success', $response['status']);
        $this->assertIsArray($response['data']);
        $this->assertEmpty($response['data']);
        $this->assertEquals('Lista de tareas', $response['message']);
    }
}
