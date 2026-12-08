
<?php

class CategoryController extends BaseController
{
    public function index()
    {
        $this->view('categories/index', [
            'pageTitle' => 'Categories'
        ]);
    }
}
