<?php

namespace Tests\Unit;

use App\Models\TaskModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

class TaskModelTest extends CIUnitTestCase
{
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

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    public function testCanCreateTask()
    {
        $data = [
            'title' => 'Test Task',
            'completed' => false
        ];

        $taskId = $this->model->createTask($data);

        $this->assertIsNumeric($taskId);
        $this->assertTrue($taskId > 0);

        // Verificar que la tarea fue creada
        $task = $this->model->getTask($taskId);
        $this->assertNotNull($task);
        $this->assertEquals('Test Task', $task['title']);
        $this->assertFalse($task['completed']);
    }

    public function testCanGetAllTasks()
    {
        // Crear tareas de prueba
        $this->model->createTask(['title' => 'Task 1', 'completed' => false]);
        $this->model->createTask(['title' => 'Task 2', 'completed' => true]);
        $this->model->createTask(['title' => 'Task 3', 'completed' => false]);

        $tasks = $this->model->getAllTasks();

        $this->assertCount(3, $tasks);
        // $this->assertEquals('Task 3', $tasks[0]['title']); // Debería estar ordenado por created_at DESC
    }

    public function testCanGetTaskById()
    {
        $data = [
            'title' => 'Specific Task',
            'completed' => true
        ];

        $taskId = $this->model->createTask($data);
        $task = $this->model->getTask($taskId);

        $this->assertNotNull($task);
        $this->assertEquals('Specific Task', $task['title']);
        $this->assertTrue($task['completed']);
        $this->assertEquals($taskId, $task['id']);
    }

    public function testCanUpdateTask()
    {
        $taskId = $this->model->createTask([
            'title' => 'Original Title',
            'completed' => false
        ]);

        $updateData = [
            'title' => 'Updated Title',
            'completed' => true
        ];

        $result = $this->model->updateTask($taskId, $updateData);
        $this->assertTrue($result);

        $task = $this->model->getTask($taskId);
        $this->assertEquals('Updated Title', $task['title']);
        $this->assertTrue($task['completed']);
    }

    public function testCanDeleteTask()
    {
        $taskId = $this->model->createTask([
            'title' => 'Task to Delete',
            'completed' => false
        ]);

        // Verificar que la tarea existe
        $task = $this->model->getTask($taskId);
        $this->assertNotNull($task);

        // Borrar tarea
        $result = $this->model->deleteTask($taskId);
        $this->assertTrue($result);

        // Verificar que la tarea ya no existe
        $task = $this->model->getTask($taskId);
        $this->assertNull($task);
    }

    public function testCanGetTasksByStatus()
    {
        // Crear tareas con diferentes estados de completitud
        $this->model->createTask(['title' => 'Incomplete Task 1', 'completed' => false]);
        $this->model->createTask(['title' => 'Complete Task 1', 'completed' => true]);
        $this->model->createTask(['title' => 'Incomplete Task 2', 'completed' => false]);
        $this->model->createTask(['title' => 'Complete Task 2', 'completed' => true]);

        $incompleteTasks = $this->model->getTasksByStatus(false);
        $completeTasks = $this->model->getTasksByStatus(true);

        $this->assertCount(2, $incompleteTasks);
        $this->assertCount(2, $completeTasks);

        foreach ($incompleteTasks as $task) {
            $this->assertFalse($task['completed']);
        }

        foreach ($completeTasks as $task) {
            $this->assertTrue($task['completed']);
        }
    }

    public function testCanToggleTask()
    {
        // Crear tarea incompleta
        $taskId = $this->model->createTask([
            'title' => 'Toggle Test',
            'completed' => false
        ]);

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

    public function testToggleNonExistentTaskReturnsFalse()
    {
        $result = $this->model->toggleTask(9999);
        $this->assertFalse($result);
    }


    public function testValidationRejectsTooLongTitle()
    {
        $data = [
            'title' => str_repeat('a', 256), // 256 caracteres, excede el máximo de 255
            'completed' => false
        ];

        $result = $this->model->validate($data);
        $this->assertFalse($result);

        $errors = $this->model->errors();
        $this->assertArrayHasKey('title', $errors);
    }

    public function testValidationAcceptsValidData()
    {
        $data = [
            'title' => 'Valid Task Title',
            'completed' => false
        ];

        $result = $this->model->validate($data);
        $this->assertTrue($result);
    }

    public function testCompletedFieldHandlesBooleanConversion()
    {
        // Prueba con la cadena 'true'
        $taskId1 = $this->model->createTask([
            'title' => 'Boolean Test 1',
            'completed' => 'true'
        ]);

        $task1 = $this->model->getTask($taskId1);
        $this->assertTrue($task1['completed']);

        // Prueba con la cadena 'false'
        $taskId2 = $this->model->createTask([
            'title' => 'Boolean Test 2',
            'completed' => 'false'
        ]);

        $task2 = $this->model->getTask($taskId2);
        $this->assertFalse($task2['completed']);

        // Prueba con el entero 1
        $taskId3 = $this->model->createTask([
            'title' => 'Boolean Test 3',
            'completed' => 1
        ]);

        $task3 = $this->model->getTask($taskId3);
        $this->assertTrue($task3['completed']);

        // Prueba con el entero 0
        $taskId4 = $this->model->createTask([
            'title' => 'Boolean Test 4',
            'completed' => 0
        ]);

        $task4 = $this->model->getTask($taskId4);
        $this->assertFalse($task4['completed']);
    }
}
