<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;

class AdminLogModel extends Model
{
    protected $table         = 'admin_logs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'admin_id',
        'admin_name',
        'action',
        'entity_type',
        'entity_id',
        'summary',
        'details',
        'ip_address',
        'created_at',
    ];

    /**
     * Fetch recent admin activity logs with optional action/entity filters.
     *
     * @return list<array<string, mixed>>
     */
    public function getFiltered(?string $action = null, ?string $entityType = null, int $limit = 300): array
    {
        $builder = $this->orderBy('created_at', 'DESC')->orderBy('id', 'DESC');

        if ($action !== null && $action !== '') {
            $builder->where('action', $action);
        }
        if ($entityType !== null && $entityType !== '') {
            $builder->where('entity_type', $entityType);
        }

        return $builder->findAll($limit);
    }

    public function update($id = null, $data = null): bool
    {
        throw new RuntimeException('Log aktivitas bersifat permanen dan tidak dapat diubah.');
    }

    public function delete($id = null, bool $purge = false)
    {
        throw new RuntimeException('Log aktivitas bersifat permanen dan tidak dapat dihapus.');
    }

    public function purgeDeleted()
    {
        throw new RuntimeException('Log aktivitas bersifat permanen dan tidak dapat dihapus.');
    }
}
