
<?php

class BaseController
{
    protected function view($view, $data = [])
    {
        $viewFile = APP_PATH . '/views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            http_response_code(404);
            die("View not found: " . htmlspecialchars($view));
        }

        // Make data available to the view
        extract($data, EXTR_SKIP);

        $pageTitle = $pageTitle ?? 'Thrift6109';

        // Load shared layout
        require APP_PATH . '/views/layouts/header.php';
        require APP_PATH . '/views/layouts/sidebar.php';
        require $viewFile;
        require APP_PATH . '/views/layouts/footer.php';
    }
}
