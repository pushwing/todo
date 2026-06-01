<?php

namespace App\Models;

use CodeIgniter\Model;

class TodoModel extends Model
{
    protected $table      = 'todos';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = ['title', 'is_completed', 'status', 'sort_order'];

    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'title' => 'required|max_length[100]',
    ];

    protected $validationMessages = [
        'title' => [
            'required'   => '제목을 입력해주세요.',
            'max_length' => '제목은 최대 100자까지 입력할 수 있습니다.',
        ],
    ];

    public function getGrouped(string $search = ''): array
    {
        $builder = $this->orderBy('sort_order', 'ASC')->orderBy('created_at', 'DESC');

        if ($search !== '') {
            $builder->like('title', $search);
        }

        $all = $builder->findAll();

        return [
            'todo'        => array_values(array_filter($all, fn($t) => $t['status'] === 'todo')),
            'in_progress' => array_values(array_filter($all, fn($t) => $t['status'] === 'in_progress')),
            'done'        => array_values(array_filter($all, fn($t) => $t['status'] === 'done')),
        ];
    }
}
