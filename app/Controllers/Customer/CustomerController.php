<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class CustomerController extends BaseController
{
    /**
     * Method index
     *
     * @return string
     */
    public function index(): string
    {
        return "<h1>Index Method of Customer Controller</h1>";
    }

    /**
     * Method add
     *
     * @return string
     */
    public function add(): string
    {
        return "<h1>Add Method of Customer Controller</h1>";
    }
}
