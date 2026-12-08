
<?php

require_once ROOT_PATH . '/app/models/Product.php';
require_once ROOT_PATH . '/app/models/Category.php';

class ProductController extends BaseController
{
    private $productModel;
    private $categoryModel;

    private $uploadDirectory;

   public function __construct()
{
    require ROOT_PATH . '/config/database.php';

    global $conn;

    $this->productModel = new Product($conn);
    $this->categoryModel = new Category($conn);

    $this->uploadDirectory = ROOT_PATH . '/public/uploads/products/';
}

    // Main product page and action dispatcher
    public function index()
    {
        $action = $_GET['action'] ?? 'index';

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
                $this->showProducts();
                break;
        }
    }

    // Display products
    private function showProducts()
    {
        $products = $this->productModel->getAll();

        $this->view('products/index', [
            'pageTitle' => 'Products',
            'products' => $products
        ]);
    }

    // Display and process add product form
    private function create()
    {
        $categories = $this->categoryModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'product_code' => trim($_POST['product_code'] ?? ''),
                'product_name' => trim($_POST['product_name'] ?? ''),
                'category_id' => (int) ($_POST['category_id'] ?? 0),
                'stock' => (int) ($_POST['stock'] ?? 1),
                'price' => (float) ($_POST['price'] ?? -1),
                'purchase_cost' => (float) ($_POST['purchase_cost'] ?? -1),
                'image' => null
            ];

            $error = $this->validateProduct($data);

            if ($error !== '') {
                $this->showCreateForm($categories, $data, $error);
                return;
            }

            try {

                $data['image'] = $this->uploadImage();

                $this->productModel->create($data);

                header('Location: ' . BASE_URL . '/index.php?page=products&success=added');
                exit;

            } catch (Throwable $e) {

                if (!empty($data['image'])) {
                    $this->removeImage($data['image']);
                }

                error_log('Product creation error: ' . $e->getMessage());

                $this->showCreateForm(
                    $categories,
                    $data,
                    'Unable to add product. Please check your information and try again.'
                );

                return;
            }
        }

        $this->showCreateForm($categories);
    }

    // Show add product form
    private function showCreateForm($categories, $data = [], $error = '')
    {
        $this->view('products/create', [
            'pageTitle' => 'Add Product',
            'categories' => $categories,
            'data' => $data,
            'productCode' => $this->productModel->generateProductCode(),
            'error' => $error
        ]);
    }

    // Display and process edit product form
    private function edit()
    {
        $id = (int) ($_GET['id'] ?? 0);

        $product = $this->productModel->findById($id);

        if (!$product) {
            $this->redirect('not_found');
        }

        $categories = $this->categoryModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'product_name' => trim($_POST['product_name'] ?? ''),
                'category_id' => (int) ($_POST['category_id'] ?? 0),
                'stock' => (int) ($_POST['stock'] ?? -1),
                'price' => (float) ($_POST['price'] ?? -1),
                'purchase_cost' => (float) ($_POST['purchase_cost'] ?? -1),
                'image' => $product['image']
            ];

            $error = $this->validateProduct($data);

            if ($error !== '') {
                $this->showEditForm($product, $categories, $data, $error);
                return;
            }

            $newImage = null;

            try {

                $newImage = $this->uploadImage();

                if ($newImage !== null) {
                    $data['image'] = $newImage;
                }

                $this->productModel->update($id, $data);

                // Remove old image only after successful update
                if ($newImage !== null && !empty($product['image'])) {
                    $this->removeImage($product['image']);
                }

                header('Location: ' . BASE_URL . '/index.php?page=products&success=updated');
                exit;

            } catch (Throwable $e) {

                if ($newImage !== null) {
                    $this->removeImage($newImage);
                }

                error_log('Product update error: ' . $e->getMessage());

                $this->showEditForm(
                    $product,
                    $categories,
                    $data,
                    'Unable to update product. Please try again.'
                );

                return;
            }
        }

        $this->showEditForm($product, $categories);
    }

    // Show edit product form
    private function showEditForm($product, $categories, $data = [], $error = '')
    {
        $this->view('products/edit', [
            'pageTitle' => 'Edit Product',
            'product' => $product,
            'categories' => $categories,
            'data' => $data,
            'error' => $error
        ]);
    }

    // Delete product
    private function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect();
        }

        $id = (int) ($_POST['id'] ?? 0);

        $product = $this->productModel->findById($id);

        if (!$product) {
            $this->redirect('not_found');
        }

        try {

            $this->productModel->delete($id);

            if (!empty($product['image'])) {
                $this->removeImage($product['image']);
            }

            header('Location: ' . BASE_URL . '/index.php?page=products&success=deleted');
            exit;

        } catch (Throwable $e) {

            error_log('Product deletion error: ' . $e->getMessage());

            header('Location: ' . BASE_URL . '/index.php?page=products&error=delete_failed');
            exit;
        }
    }

    // Validate product information
    private function validateProduct($data)
    {
        if (
            $data['product_name'] === '' ||
            $data['category_id'] <= 0 ||
            $data['stock'] < 0 ||
            $data['price'] < 0 ||
            $data['purchase_cost'] < 0
        ) {
            return 'Please provide valid product information.';
        }

        if (!$this->categoryModel->findById($data['category_id'])) {
            return 'Please select a valid category.';
        }

        return '';
    }

    // Handle product image upload
    private function uploadImage()
    {
        if (
            !isset($_FILES['product_image']) ||
            $_FILES['product_image']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            return null;
        }

        if ($_FILES['product_image']['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Image upload failed.');
        }

        if ($_FILES['product_image']['size'] > 5 * 1024 * 1024) {
            throw new RuntimeException('Image must not exceed 5MB.');
        }

        $imageInfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $imageInfo->file($_FILES['product_image']['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mimeType])) {
            throw new RuntimeException('Only JPG, PNG, and WEBP images are allowed.');
        }

        if (!is_dir($this->uploadDirectory)) {
            mkdir($this->uploadDirectory, 0755, true);
        }

        $imageName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];

        $destination = $this->uploadDirectory . $imageName;

        if (!move_uploaded_file($_FILES['product_image']['tmp_name'], $destination)) {
            throw new RuntimeException('Unable to save product image.');
        }

        return $imageName;
    }

    // Remove an image safely
    private function removeImage($imageName)
    {
        $imageName = basename($imageName);
        $path = $this->uploadDirectory . $imageName;

        if (is_file($path)) {
            unlink($path);
        }
    }

    // Redirect helper
    private function redirect($status = '')
    {
        $url = BASE_URL . '/index.php?page=products';

        if ($status !== '') {
            $url .= '&error=' . urlencode($status);
        }

        header('Location: ' . $url);
        exit;
    }
}
