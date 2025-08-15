<?php

namespace App\Controllers;

class Home extends BaseController
{    
    /**
     * Method index
     *
     * @return string
     */
    public function index(): string
    {
        return view('welcome_message');

        // return stringToUpper("dushyant");
    }
}
