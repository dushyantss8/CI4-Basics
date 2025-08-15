<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class SellerController extends BaseController
{
    /**
     * Method index
     *
     * @return string
     */
    public function index(): string
    {
        return "<h1>Index Method of Seller Controller</h1>";
    }

    /**
     * Method add
     *
     * @return string
     */
    public function add(): string
    {
        return "<h1>Add Method of Seller Controller</h1>";
    }
}
