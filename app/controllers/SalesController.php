
<?php

require_once APP_PATH . '/models/Sales.php';

class SalesController extends BaseController
{
    private $salesModel;

    public function __construct()
    {
        require ROOT_PATH . '/config/database.php';

        $this->salesModel = new Sales($conn);
    }

    public function index()
    {
        $action = $_GET['action'] ?? 'index';

        if ($action === 'record') {
            $this->recordSale();
            return;
        }

        $this->showSales();
    }

    // Display sales history
    private function showSales()
    {
        $search = trim($_GET['search'] ?? '');

        $perPage = 10;

        $totalSales = $this->salesModel->countSales($search);

        $totalPages = max(
            1,
            (int) ceil($totalSales / $perPage)
        );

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

        $sales = $this->salesModel->getAllSales(
            $search,
            $perPage,
            $offset
        );

        $products = $this->salesModel->getAvailableProducts();

        $summary = $this->salesModel->getSummary();

        $this->view('sales/index', [
            'pageTitle' => 'Sales',
            'sales' => $sales,
            'products' => $products,
            'summary' => $summary,
            'search' => $search,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'totalSales' => $totalSales,
            'perPage' => $perPage
        ]);
    }

    // Process a product sale
    private function recordSale()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?page=sales');
            exit;
        }

        $productId = filter_input(
            INPUT_POST,
            'product_id',
            FILTER_VALIDATE_INT
        );

        if (!$productId || $productId < 1) {
            $_SESSION['error'] = "Please select a valid product.";

            header('Location: ' . BASE_URL . '/index.php?page=sales');
            exit;
        }

        try {
            $this->salesModel->recordSale($productId);

            $_SESSION['success'] = "Product sale recorded successfully.";

        } catch (Throwable $e) {
            error_log("Sales Error: " . $e->getMessage());

            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: ' . BASE_URL . '/index.php?page=sales');
        exit;
    }
}
