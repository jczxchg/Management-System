
<?php

class SalesController extends BaseController
{
    public function index()
    {
        $this->view('sales/index', [
            'pageTitle' => 'Sales History'
        ]);
    }
}
