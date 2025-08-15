<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AdminController extends BaseController
{    
    /**
     * Method index
     *
     * @return string
     */
    public function index(): string
    {
        return "<h1>Index Method of Admin Controller</h1>";
    }

    /**
     * Method add
     *
     * @return string
     */
    public function add(): string
    {
        return "<h1>Add Method of Admin Controller</h1>";
    }
}
