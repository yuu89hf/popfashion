<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ProtectAdminLogsImmutable extends Migration
{
    public function up(): void
    {
        $this->db->query(
            "CREATE TRIGGER IF NOT EXISTS trg_admin_logs_no_update
             BEFORE UPDATE ON admin_logs
             BEGIN
                 SELECT RAISE(ABORT, 'Admin logs are immutable and cannot be updated.');
             END;"
        );

        $this->db->query(
            "CREATE TRIGGER IF NOT EXISTS trg_admin_logs_no_delete
             BEFORE DELETE ON admin_logs
             BEGIN
                 SELECT RAISE(ABORT, 'Admin logs are immutable and cannot be deleted.');
             END;"
        );
    }

    public function down(): void
    {
        $this->db->query('DROP TRIGGER IF EXISTS trg_admin_logs_no_update;');
        $this->db->query('DROP TRIGGER IF EXISTS trg_admin_logs_no_delete;');
    }
}
