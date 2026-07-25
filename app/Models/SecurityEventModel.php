<?php
namespace App\Models;

use CodeIgniter\Model;

/**
 * SecurityEventModel — persistence layer for the decision/audit log.
 *
 * Every row is the observable "Decision" output of Algorithm 1:
 * a REJECTED, DENIED, or ALERT branch that fired while processing a
 * transaction, a login attempt, or a blockchain verification pass.
 */
class SecurityEventModel extends Model
{
    protected $table            = 'security_events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'event_type',
        'decision',
        'severity',
        'description',
        'context_json',
        'user_id',
        'ip_address',
        'request_path',
        'created_at',
    ];

    /**
     * Record a decision-branch event. Never throws — a logging failure
     * must not block the request that triggered it.
     */
    public function record(
        string $eventType,
        string $decision,
        string $severity,
        string $description,
        array $context = [],
        ?int $userId = null,
        ?string $ipAddress = null,
        ?string $requestPath = null
    ): void {
        try {
            $this->insert([
                'event_type'   => $eventType,
                'decision'     => $decision,
                'severity'     => $severity,
                'description'  => $description,
                'context_json' => $context ? json_encode($context) : null,
                'user_id'      => $userId,
                'ip_address'   => $ipAddress,
                'request_path' => $requestPath,
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'SecurityEventModel::record failed: ' . $e->getMessage());
        }
    }
}
