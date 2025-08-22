<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table            = 'tasks';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['title', 'completed'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [
        'completed' => 'boolean', // Asegura que completed sea booleano
    ];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules = [
        'title' => 'required|min_length[4]|max_length[255]',
        // 'completed' => 'required,in_list[1,0,true,false]'
    ];

    protected $validationMessages = [
        'title' => [
            'required' => 'El título es requerido.',
            'min_length' => 'El título debe tener al menos 4 caracteres.',
            'max_length' => 'El título no puede exceder los 255 caracteres.'
        ],
        'completed' => [
            'required' => 'El estado de completado es requerido.',
            'in_list' => 'El estado de completado debe ser verdadero o falso.'
        ]
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Consultar todas las tareas ordenadas por fecha creacion
     */
    public function getAllTasks()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    /**
     * Consultar tarea por ID
     */
    public function getTask($id)
    {
        return $this->find($id);
    }

    /**
     * Crear nueva tarea
     */
    public function createTask($data)
    {
        // Verifica que completed es boolean
        if (isset($data['completed'])) {
            $data['completed'] = filter_var($data['completed'], FILTER_VALIDATE_BOOLEAN);
        }

        return $this->insert($data);
    }

    /**
     * Actualizar tarea
     */
    public function updateTask($id, $data)
    {
        // Verifica que completed es boolean
        if (isset($data['completed'])) {
            $data['completed'] = filter_var($data['completed'], FILTER_VALIDATE_BOOLEAN);
        }

        return $this->update($id, $data);
    }

    /**
     * Eliminar una tarea
     */
    public function deleteTask($id)
    {
        return $this->delete($id);
    }

    /**
     * Consultar tareas por estado
     */
    public function getTasksByStatus($completed = false)
    {
        return $this->where('completed', $completed)->orderBy('created_at', 'DESC')->findAll();
    }

    /**
     * Cambiar estado tarea
     */
    public function toggleTask($id)
    {
        $task = $this->find($id);
        if (!$task) {
            return false;
        }

        return $this->update($id, ['completed' => !$task['completed']]);
    }
}
