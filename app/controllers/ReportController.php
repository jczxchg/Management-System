
<?php

require_once APP_PATH . '/models/Report.php';

class ReportController extends BaseController
{
    private $reportModel;

    public function __construct()
    {
        require ROOT_PATH . '/config/database.php';

        $this->reportModel = new Report($conn);
    }

    public function index()
    {
        $action = $_GET['action'] ?? 'index';

        if ($action === 'add_savings') {
            $this->addSavings();
            return;
        }

        $this->showReports();
    }

    // Display reports
    private function showReports()
    {
        $perPage = 10;

        $totalRecords = $this->reportModel->countSales();

        $totalPages = max(
            1,
            (int) ceil($totalRecords / $perPage)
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

        $summary = $this->reportModel->getSummary();

        $sales = $this->reportModel->getSalesHistory(
            $perPage,
            $offset
        );

        $savings = $this->reportModel->getSavings();

        $this->view('reports/index', [
            'pageTitle' => 'Reports',
            'summary' => $summary,
            'sales' => $sales,
            'savings' => $savings,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'totalRecords' => $totalRecords,
            'perPage' => $perPage
        ]);
    }

    // Add savings
    private function addSavings()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?page=reports');
            exit;
        }

        $amount = filter_input(
            INPUT_POST,
            'amount',
            FILTER_VALIDATE_FLOAT
        );

        $description = trim($_POST['description'] ?? '');

        if ($amount === false || $amount === null || $amount <= 0) {
            $_SESSION['error'] = "Please enter a valid savings amount.";

            header('Location: ' . BASE_URL . '/index.php?page=reports');
            exit;
        }

        if ($description === '') {
            $_SESSION['error'] = "Please enter a savings description.";

            header('Location: ' . BASE_URL . '/index.php?page=reports');
            exit;
        }

        if (strlen($description) > 255) {
            $_SESSION['error'] = "Description must not exceed 255 characters.";

            header('Location: ' . BASE_URL . '/index.php?page=reports');
            exit;
        }

        try {
            $this->reportModel->addSavings($amount, $description);

            $_SESSION['success'] = "Savings record added successfully.";

        } catch (Throwable $e) {
            error_log("Savings Error: " . $e->getMessage());

            $_SESSION['error'] = "Unable to add savings record.";
        }

        header('Location: ' . BASE_URL . '/index.php?page=reports');
        exit;
    }
}
