<?php

namespace App\Models;

use CodeIgniter\Model;

class UdyamRegistrationModel extends Model
{
    protected $table            = 'udyam_registrations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
    'user_id',
    'company_id',
    'udyam_number',
    'msme_category',
    'document_id',
    'certificate_file_name',
    'certificate_file_path',
    'verification_status',
    'admin_remarks',
    'verified_by',
    'verified_at',
];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}