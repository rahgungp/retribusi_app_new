<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * security_events — decision/audit log for every REJECT / DENY / ALERT
 * branch produced by the MLSF–ISEF procedure (Algorithm 1).
 *
 * This table is what turns Algorithm 1 from a linear step list into a
 * verifiable Input → Process → Decision → Output procedure: every
 * decision branch (input validation fail, auth fail, blockchain tamper
 * detected) writes a row here, so the "Decision" output is observable,
 * not just implied by application logs.
 */
class CreateSecurityEventsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'event_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 64,
                'comment'    => 'e.g. INPUT_VALIDATION_FAILED, UNAUTHORIZED_ACCESS, LOGIN_FAILED, BLOCKCHAIN_INTEGRITY_BREACH, INVALID_TRANSACTION_STATE',
            ],
            'decision' => [
                'type'       => 'ENUM',
                'constraint' => ['REJECTED', 'DENIED', 'ALERT'],
                'comment'    => 'Decision output of Algorithm 1 branching logic',
            ],
            'severity' => [
                'type'       => 'ENUM',
                'constraint' => ['low', 'medium', 'high', 'critical'],
                'default'    => 'medium',
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'context_json' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
            ],
            'ip_address' => [
                'type'       => 'VARCHAR',
                'constraint' => 45,
                'null'       => true,
            ],
            'request_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey(['event_type', 'created_at']);
        $this->forge->addKey('created_at');
        $this->forge->createTable('security_events', true, [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ]);
    }

    public function down(): void
    {
        $this->forge->dropTable('security_events', true);
    }
}
