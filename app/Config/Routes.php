<?php

use App\Controllers\Admin\AdminController;
use App\Controllers\Customer\CustomerController;
use App\Controllers\Seller\SellerController;
use App\Controllers\SiteController;
use App\Controllers\StudentController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index', ["filter" => "country_check"]);

// Array callable method to add the controller method to a route
$routes->get('/site', [SiteController::class, "index"]);

// $routes->get('/student-details', [SiteController::class, "getRollNumber"]);

/**
 * Route placeholders or params
 * 
 * 1. (:num) -> Numeric values
 * 2. (:alpha) -> Alphabetic Characters Only
 * 3. (:alphanum) -> Alphabets + Numeric Values
 * 4. (:any) -> Any kind of value except some characters need to be escaped
 */

// $routes->get('/student-details/(:num)', [SiteController::class, "getRollNumber"]);
// $routes->get('/student-details/(:alpha)', [SiteController::class, "getRollNumber"]);
// $routes->get('/student-details/(:alphanum)', [SiteController::class, "getRollNumber"]);
// $routes->get('/student-details/(:any)', [SiteController::class, "getRollNumber"]);

// Passing multiple params
$routes->get(
    '/student-details/(:num)/(:alpha)',
    [
        SiteController::class,
        "getRollNumber"
    ]
);

// If using string then need to pass like this 
// $routes->get('/student-details/(:any)', "SiteController::getRollNumber/$1");

// The following URL is for the purpose to demonstrate how to access URL params
$routes->get('/product-info', [SiteController::class, "getProductInfo"]);

/**
 * Route prefix & Route Groups
 */

// For Admin
$routes->group(
    "admin",
    function ($routes) {
        $routes->get("/", [AdminController::class, "index"]);
        $routes->get("add", [AdminController::class, "add"]);
    }
);

// For Customer
$routes->group(
    "customer",
    function ($routes) {
        $routes->get("/", [CustomerController::class, "index"]);
        $routes->get("add", [CustomerController::class, "add"]);
    }
);

// For Seller
$routes->group(
    "seller",
    function ($routes) {
        $routes->get("/", [SellerController::class, "index"]);
        $routes->get("add", [SellerController::class, "add"]);
    }
);

/**
 * Route Request Method Types
 * 
 * Request Methods
 * GET           -->  To get data from Server
 * POST          -->  Submit/post data to Server
 * PUT/PATCH     -->  Update data
 * DELETE        -->  Delete data
 */
$routes->group(
    "students",
    function ($routes) {
        $routes->get("/", [StudentController::class, "index"]);
        $routes->get("(:num)", [StudentController::class, "getStudentById"]);
        $routes->post("add", [StudentController::class, "add"]);

        // $routes->put("update", [StudentController::class, "update"]);
        // $routes->patch("update", [StudentController::class, "update"]);
        // Instead use match to combine different request methods
        $routes->match(
            ["put", "patch"],
            "update/(:num)",
            [StudentController::class, "update"]
        );

        $routes->delete("delete/(:num)", [StudentController::class, "delete"]);
    }
);

/**
 * Resource Routes : -
 */
// $routes->resource("employees");
// OR More Specific : -
$routes->resource("employees", ["controller" => "EmployeeController"]);

// Access denied route
$routes->get(
    "access-denied",
    function () {
        return "<h1>Access Denied.</h1>";
    }
);
