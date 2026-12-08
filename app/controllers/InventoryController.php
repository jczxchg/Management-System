<?php

require_once ROOT_PATH . '/app/models/Inventory.php';

class InventoryController extends BaseController
{
    private $inventoryModel;

    public function __construct()
    {
        require ROOT_PATH . '/config/database.php';

        $this->inventoryModel = new Inventory($conn);
    }

    public function index()
    {
        $action = $_GET['action'] ?? 'list';

        if ($action === 'movement') {
            $this->recordMovement();
            return;
        }

        $this->showInventory();
    }

    private function showInventory()
    {
        $search = trim($_GET['search'] ?? '');
        $filter = $_GET['filter'] ?? 'all';

        $allowedFilters = ['all', 'available', 'out_of_stock'];

        if (!in_array($filter, $allowedFilters, true)) {
            $filter = 'all';
        }

        // Pagination settings
        $perPage = 10;

        $totalProducts = $this->inventoryModel->countInventoryProducts(
            $search,
            $filter
        );

        $totalPages = max(1, (int) ceil($totalProducts / $perPage));

        // Get and validate the current page number.
        $currentPage = isset($_GET['page_number'])
            ? (int) $_GET['page_number']
            : 1;

        if ($currentPage < 1) {
            $currentPage = 1;
        }

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }
        $offset = ($currentPage - 1) * $perPage;

        // Get products for the current page
        $products = $this->inventoryModel->getAllProducts(
            $search,
            $filter,
            $perPage,
            $offset
        );

        $summary = $this->inventoryModel->getSummary();
        $movements = $this->inventoryModel->getRecentMovements();

        $this->view('inventory/index', [
            'pageTitle' => 'Inventory',
            'products' => $products,
            'summary' => $summary,
            'movements' => $movements,
            'search' => $search,
            'filter' => $filter,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'totalProducts' => $totalProducts,
            'perPage' => $perPage
        ]);
    }

    private function recordMovement()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('error=invalid_request');
        }

        $productId = filter_input(
            INPUT_POST,
            'product_id',
            FILTER_VALIDATE_INT
        );

        $quantity = filter_input(
            INPUT_POST,
            'quantity',
            FILTER_VALIDATE_INT
        );

        $movementType = $_POST['movement_type'] ?? '';

        if (
            !$productId ||
            !$quantity ||
            $quantity < 1 ||
            !in_array($movementType, ['IN', 'OUT'], true)
        ) {
            $this->redirect('error=invalid_input');
        }

        try {
            $this->inventoryModel->recordMovement(
                $productId,
                $movementType,
                $quantity
            );

            $this->redirect('success=movement_recorded');

        } catch (Throwable $e) {
            error_log($e->getMessage());

            if (str_contains($e->getMessage(), 'Insufficient stock')) {
                $this->redirect('error=insufficient_stock');
            }

            if (str_contains($e->getMessage(), 'Product not found')) {
                $this->redirect('error=product_not_found');
            }

            $this->redirect('error=movement_failed');
        }
    }

    private function redirect($query = '')
    {
        $url = BASE_URL . '/index.php?page=inventory';

        if ($query !== '') {
            $url .= '&' . $query;
        }

        header('Location: ' . $url);
        exit;
    }
}