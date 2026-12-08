<?php

require_once APP_PATH . '/models/Dashboard.php';

class DashboardController extends BaseController
{
    private $dashboardModel;

    public function __construct()
    {
        require ROOT_PATH . '/config/database.php';

        $this->dashboardModel = new Dashboard($conn);
    }

    public function index()
    {
        $this->view('dashboard/index', [
            'pageTitle' => 'Dashboard',
            'summary' => $this->dashboardModel->getSummary(),
            'recentSales' => $this->dashboardModel->getRecentSales(),
            'recentMovements' => $this->dashboardModel->getRecentMovements()
        ]);
    }
}