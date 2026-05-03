<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
     public function index(): string
    {
        return $this->view('pages/dashboard'); 
    }
}
