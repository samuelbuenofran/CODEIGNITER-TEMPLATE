<?php

namespace App\Models;

use CodeIgniter\Model;

class ResourceModel extends Model
{
    protected $table            = 'resources';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'title', 'description', 'category', 'url', 'author', 
        'price', 'rating', 'tags', 'notes'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules = [
        'title'    => 'required|min_length[3]|max_length[255]',
        'category' => 'required|in_list[software,hardware,books,courses,schools,facebook_groups,instagram_pages,websites,subreddits]',
        'url'      => 'permit_empty|valid_url|max_length[500]',
        'rating'   => 'permit_empty|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
    ];
    protected $validationMessages   = [];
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

    public function getByCategory($category)
    {
        return $this->where('category', $category)->findAll();
    }

    public function searchResources($query, $category = null)
    {
        $builder = $this->builder();
        $builder->groupStart()
                ->like('title', $query)
                ->orLike('description', $query)
                ->orLike('tags', $query)
                ->groupEnd();
        
        if ($category) {
            $builder->where('category', $category);
        }
        
        return $builder->get()->getResultArray();
    }
}