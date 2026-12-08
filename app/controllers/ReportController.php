
<?php

class ReportController extends BaseController
{
    public function index()
    {
        $this->view('reports/index', [
            'pageTitle' => 'Reports'
        ]);
    }
}
