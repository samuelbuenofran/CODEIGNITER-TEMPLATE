<?php

namespace App\Controllers;

use App\Models\ResourceModel;

class Resources extends BaseController
{
    protected $resourceModel;
    protected $categories = [
        'software' => 'Software',
        'hardware' => 'Hardware', 
        'books' => 'Books',
        'courses' => 'Courses',
        'schools' => 'Schools',
        'facebook_groups' => 'Facebook Groups',
        'instagram_pages' => 'Instagram Pages',
        'websites' => 'Websites',
        'subreddits' => 'Subreddits'
    ];

    public function __construct()
    {
        $this->resourceModel = new ResourceModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Resource Manager',
            'categories' => $this->categories
        ];
        return view('resources/index', $data);
    }

    public function category($category = null)
    {
        if (!array_key_exists($category, $this->categories)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Category not found');
        }

        $resources = $this->resourceModel->getByCategory($category);
        
        $data = [
            'title' => $this->categories[$category],
            'category' => $category,
            'categoryName' => $this->categories[$category],
            'resources' => $resources
        ];
        
        return view('resources/category', $data);
    }

    public function add($category = null)
    {
        if ($this->request->getMethod() === 'POST') {
            $data = $this->request->getPost();
            
            if ($this->resourceModel->save($data)) {
                return redirect()->to('/resources/category/' . $data['category'])
                                ->with('success', 'Resource added successfully!');
            } else {
                return redirect()->back()->withInput()
                                ->with('errors', $this->resourceModel->errors());
            }
        }

        $data = [
            'title' => 'Add Resource',
            'categories' => $this->categories,
            'selectedCategory' => $category
        ];
        
        return view('resources/add', $data);
    }

    public function edit($id)
    {
        $resource = $this->resourceModel->find($id);
        
        if (!$resource) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Resource not found');
        }

        if ($this->request->getMethod() === 'POST') {
            $data = $this->request->getPost();
            
            if ($this->resourceModel->update($id, $data)) {
                return redirect()->to('/resources/category/' . $data['category'])
                                ->with('success', 'Resource updated successfully!');
            } else {
                return redirect()->back()->withInput()
                                ->with('errors', $this->resourceModel->errors());
            }
        }

        $data = [
            'title' => 'Edit Resource',
            'categories' => $this->categories,
            'resource' => $resource
        ];
        
        return view('resources/edit', $data);
    }

    public function delete($id)
    {
        $resource = $this->resourceModel->find($id);
        
        if (!$resource) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Resource not found');
        }

        if ($this->resourceModel->delete($id)) {
            return redirect()->to('/resources/category/' . $resource['category'])
                            ->with('success', 'Resource deleted successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to delete resource');
        }
    }

    public function search()
    {
        $query = $this->request->getGet('q');
        $category = $this->request->getGet('category');
        
        $resources = $this->resourceModel->searchResources($query, $category);
        
        $data = [
            'title' => 'Search Results',
            'query' => $query,
            'category' => $category,
            'categories' => $this->categories,
            'resources' => $resources
        ];
        
        return view('resources/search', $data);
    }
}