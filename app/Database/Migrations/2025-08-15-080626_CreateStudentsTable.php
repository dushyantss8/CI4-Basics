<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStudentsTable extends Migration
{
    /**
     * Method up
     *
     * @return void
     */
    public function up()
    {
        $this->forge->addField(
            [
                "id" => [
                    "type" => "INT",
                    "auto_increment" => true,
                    "unsigned" => true
                ],
                "name" => [
                    "type" => "VARCHAR",
                    "null" => false,
                    "constraint" => 50
                ],
                "gender" => [
                    "type" => "VARCHAR",
                    "null" => false,
                    "constraint" => 20
                ],
                "email" => [
                    "type" => "VARCHAR",
                    "null" => false,
                    "constraint" => 50
                ],
                "phone_no" => [
                    "type" => "VARCHAR",
                    "null" => false,
                    "constraint" => 20
                ],
                "created_at datetime default current_timestamp"
            ]
        );

        $this->forge->addPrimaryKey("id");

        $this->forge->createTable("students");
    }

    /**
     * Method down
     *
     * @return void
     */
    public function down()
    {
        $this->forge->dropTable("students", true);
    }
}
