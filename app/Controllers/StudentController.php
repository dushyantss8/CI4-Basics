<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\StudentModel;
use Faker\Factory;

class StudentController extends BaseController
{
    private $_studentModelObject;

    /**
     * Method __construct
     *
     * @return void
     */
    public function __construct()
    {
        $this->_studentModelObject = new StudentModel();
    }

    /**
     * Method index GET
     *
     * @return \CodeIgniter\HTTP\Response
     */
    public function index()
    {
        $students = $this->_studentModelObject->findAll();

        return $this->response->setJSON(
            [
                "status"  => "success",
                "message" => "Students retrieved successfully",
                "count"   => count($students),
                "data"    => $students
            ]
        );
    }


    /**
     * Method getStudentById
     *
     * @param int $id [explicite description]
     *
     * @return void
     */
    public function getStudentById(int $id)
    {
        $student = $this->_studentModelObject->find($id);

        if ($student) {
            return $this->response->setJSON(
                [
                    "status"  => "success",
                    "message" => "Student retrieved successfully",
                    "data"    => $student
                ]
            );
        } else {
            return $this->response->setJSON(
                [
                    "status"  => "error",
                    "message" => "Student not found",
                    "data"    => null
                ]
            )->setStatusCode(404);
        }
    }

    /**
     * Method add POST
     *
     * @return \CodeIgniter\HTTP\Response
     */
    public function add()
    {
        $faker = \Faker\Factory::create();

        $genders = ["Male", "Female"];

        $data = [
            "name"     => $faker->name(),
            "email"    => $faker->email(),
            "gender"   => $faker->randomElement($genders),
            "phone_no" => $faker->phoneNumber()
        ];

        $this->_studentModelObject->insert($data);

        return $this->response->setJSON(
            [
                "status"  => "success",
                "message" => "Student added successfully!",
                "data"    => $data
            ]
        );
    }


    /**
     * Method update
     *
     * @param int $id [explicite description]
     *
     * @return \CodeIgniter\HTTP\Response
     */
    public function update(int $id)
    {
        if (! $this->_studentModelObject->find($id)) {
            return $this->response->setJSON(
                [
                    "status"  => "error",
                    "message" => "Student not found"
                ]
            )->setStatusCode(404);
        }

        $allowedFields = ['name', 'email', 'gender', 'phone_no'];
        $input = array_intersect_key(
            (array) $this->request->getJSON(true),
            array_flip($allowedFields)
        );

        if (empty($input)) {
            return $this->response->setJSON(
                [
                    "status"  => "error",
                    "message" => "No valid fields provided for update"
                ]
            )->setStatusCode(400);
        }

        $this->_studentModelObject->update($id, $input);

        return $this->response->setJSON(
            [
                "status"  => "success",
                "message" => "Student updated successfully",
                "data"    => $this->_studentModelObject->find($id)
            ]
        );
    }


    /**
     * Method delete
     *
     * @param int $id [explicite description]
     *
     * @return void
     */
    public function delete(int $id)
    {
        if (! $this->_studentModelObject->find($id)) {
            return $this->response->setJSON(
                [
                    "status"  => "error",
                    "message" => "Student not found"
                ]
            )->setStatusCode(404);
        }

        $this->_studentModelObject->delete($id);

        return $this->response->setJSON(
            [
                "status"  => "success",
                "message" => "Student deleted successfully"
            ]
        );
    }
}
