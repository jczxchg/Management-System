
<?php

class SettingsController extends BaseController
{
    public function index()
    {
        $this->view('settings/index', [
            'pageTitle' => 'Settings'
        ]);
    }
}
