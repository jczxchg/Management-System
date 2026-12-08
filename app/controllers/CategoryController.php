<?php

require_once ROOT_PATH . '/app/models/Category.php';

class CategoryController extends BaseController
{
    private $categoryModel;

    public function __construct()
    {
        require ROOT_PATH . '/config/database.php';

        $this->categoryModel = new Category($conn);
    }

    public function index()
    {
        $action = $_GET['action'] ?? 'list';

        switch ($action) {
            case 'create':
                $this->create();
                break;

            case 'edit':
                $this->edit();
                break;

            case 'delete':
                $this->delete();
                break;

            default:
                $this->showCategories();
                break;
        }
    }

    private function showCategories()
    {
        $categories = $this->categoryModel->getAll();

        $this->view('categories/index', [
            'pageTitle' => 'Categories',
            'categories' => $categories
        ]);
    }

    private function create()
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $categoryName = trim($_POST['category_name'] ?? '');

            if ($categoryName === '') {
                $error = 'Category name is required.';
            } elseif ($this->categoryModel->nameExists($categoryName)) {
                $error = 'This category already exists.';
            } else {
                try {
                    $this->categoryModel->create($categoryName);
                    $this->redirect('success=created');
                } catch (Throwable $e) {
                    error_log($e->getMessage());
                    $error = 'Unable to create category.';
                }
            }
        }

        $this->view('categories/create', [
            'pageTitle' => 'Add Category',
            'error' => $error,
            'categoryName' => $categoryName ?? ''
        ]);
    }

    private function edit()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            $this->redirect('error=invalid');
        }

        $category = $this->categoryModel->findById($id);

        if (!$category) {
            $this->redirect('error=not_found');
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $categoryName = trim($_POST['category_name'] ?? '');

            if ($categoryName === '') {
                $error = 'Category name is required.';
            } elseif ($this->categoryModel->nameExists($categoryName, $id)) {
                $error = 'Another category already uses this name.';
            } else {
                try {
                    $this->categoryModel->update($id, $categoryName);
                    $this->redirect('success=updated');
                } catch (Throwable $e) {
                    error_log($e->getMessage());
                    $error = 'Unable to update category.';
                }
            }
        }

        $this->view('categories/edit', [
            'pageTitle' => 'Edit Category',
            'category' => $category,
            'categoryName' => $categoryName ?? $category['category_name'],
            'error' => $error
        ]);
    }

    private function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('error=invalid');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            $this->redirect('error=invalid');
        }

        $category = $this->categoryModel->findById($id);

        if (!$category) {
            $this->redirect('error=not_found');
        }

        if ($this->categoryModel->countProducts($id) > 0) {
            $this->redirect('error=has_products');
        }

        try {
            $this->categoryModel->delete($id);
            $this->redirect('success=deleted');
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->redirect('error=delete_failed');
        }
    }

    private function redirect($query = '')
    {
        $url = BASE_URL . '/index.php?page=categories';

        if ($query !== '') {
            $url .= '&' . $query;
        }

        header('Location: ' . $url);
        exit;
    }
}