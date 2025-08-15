<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class GenerateStudentsData extends Seeder
{
    /**
     * Method run
     *
     * @return void
     */
    public function run()
    {
        // $data = [
        //     [
        //         "name"     => "James MgGill",
        //         "email"    => "james.007mggill@yahoo.com",
        //         "gender"   => "Male",
        //         "phone_no" => "+1253355897"
        //     ],
        //     [
        //         "name"     => "Alice Johnson",
        //         "email"    => "alice.johnson@gmail.com",
        //         "gender"   => "Female",
        //         "phone_no" => "+14165551234"
        //     ],
        //     [
        //         "name"     => "Robert Brown",
        //         "email"    => "robert.brown@hotmail.com",
        //         "gender"   => "Male",
        //         "phone_no" => "+19876543210"
        //     ],
        //     [
        //         "name"     => "Sophia Miller",
        //         "email"    => "sophia.miller@outlook.com",
        //         "gender"   => "Female",
        //         "phone_no" => "+447911123456"
        //     ],
        //     [
        //         "name"     => "David Wilson",
        //         "email"    => "david.wilson@gmail.com",
        //         "gender"   => "Male",
        //         "phone_no" => "+33123456789"
        //     ]
        // ];

        // // Insert multiple rows at once
        // $this->db->table("students")->insertBatch($data);

        for ($i = 0; $i < 1000; $i++) {
            $data = $this->_getStudentsData();

            $this->db->table("students")->insert($data);
        }
    }

    // Or use Faker factory to generate dummy data    

    /**
     * Method getStudentsData
     *
     * @return array
     */
    private function _getStudentsData(): array
    {
        $faker = Factory::create();

        $genders = ["Male", "Female"];

        return [
            "name" => $faker->name(),
            "email" => $faker->email(),
            "gender" => $faker->randomElement($genders),
            "phone_no" => $faker->phoneNumber()
        ];
    }
}
