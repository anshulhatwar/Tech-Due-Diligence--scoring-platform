<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminAuditLogModel extends Model
{
    protected $table            = 'admin_audit_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'admin_user_id',
        'action',
        'entity_type',
        'entity_id',
        'description',
        'ip_address',
    ];

    protected $useTimestamps = false;
}