<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class SiteController extends BaseController
{
    /**
     * Method index
     *
     * @return string
     */
    public function index(): string
    {
        $name = "Dushyant Vishwakarma";
        $email = "dushyantss8@gmail.com";

        $data = compact("name", "email");

        return view("site/page", $data);
    }


    /**
     * Method getRollNumber
     *
     * @param int    $rollNumber [explicite description]
     * @param string $name       [explicite description]
     *
     * @return string
     */
    public function getRollNumber(int $rollNumber, string $name): string
    {
        return "<h1>Roll Number: $rollNumber</h1><h1>Name: $name</h1>";
    }

    /**
     * Method getProductInfo
     *
     * @return string
     */
    public function getProductInfo(): string
    {
        // How to access URL Params : -

        $productId = $this->request->getVar("id");
        $productName = $this->request->getVar("name");

        // For debugging 
        // echo "<pre>";
        // print_r($this->request->getVar());
        // die();

        if ($productId && $productName) {
            return "
            <h1>Product ID: $productId</h1><h1>Product Name: $productName</h1>
            ";
        }

        return "Please provide productId & productName in the URL Params.";
    }
}
