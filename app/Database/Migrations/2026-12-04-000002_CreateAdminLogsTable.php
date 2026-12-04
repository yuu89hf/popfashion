<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdminLogsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INTEGER', 'auto_increment' => true],
            'admin_id'    => ['type' => 'INTEGER', 'null' => true],
            'admin_name'  => ['type' => 'VARCHAR', 'constraint' => 120],
            'action'      => ['type' => 'VARCHAR', 'constraint' => 40],
            'entity_type' => ['type' => 'VARCHAR', 'constraint' => 40],
            'entity_id'   => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'summary'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'details'     => ['type' => 'TEXT', 'null' => true],
            'ip_address'  => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['action', 'entity_type']);
        $this->forge->createTable('admin_logs', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('admin_logs', true);
    }
}
