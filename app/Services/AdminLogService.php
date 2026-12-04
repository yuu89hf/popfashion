<?php

namespace App\Services;

use App\Models\AdminLogModel;
use Config\Services;
use Throwable;

class AdminLogService
{
    /** @var array<string, array{label: string, badge: string}> */
    public const ACTION_META = [
        'create' => ['label' => 'Tambah', 'badge' => 'text-bg-success'],
        'update' => ['label' => 'Ubah', 'badge' => 'text-bg-primary'],
        'stock'  => ['label' => 'Ubah Stok', 'badge' => 'text-bg-info'],
        'delete' => ['label' => 'Hapus', 'badge' => 'text-bg-danger'],
        'status' => ['label' => 'Ubah Status', 'badge' => 'text-bg-warning'],
        'export' => ['label' => 'Export', 'badge' => 'text-bg-secondary'],
    ];

    /** @var array<string, string> */
    public const ENTITY_LABELS = [
        'product'  => 'Produk',
        'category' => 'Kategori',
        'order'    => 'Pesanan',
        'report'   => 'Laporan',
    ];

    /**
     * Persist an admin audit event without interrupting the main request on failure.
     *
     * @param array<string, mixed>|null $details
     */
    public static function record(
        string $action,
        string $entityType,
        ?string $entityId,
        string $summary,
        ?array $details = null
    ): void {
        try {
            $session = session();
            $request = Services::request();

            $model = new AdminLogModel();
            $model->insert([
                'admin_id'    => $session->get('user_id') ? (int) $session->get('user_id') : null,
                'admin_name'  => (string) ($session->get('user_name') ?: 'Administrator'),
                'action'      => $action,
                'entity_type' => $entityType,
                'entity_id'   => $entityId,
                'summary'     => mb_substr($summary, 0, 255),
                'details'     => $details !== null ? json_encode($details, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                'ip_address'  => method_exists($request, 'getIPAddress') ? (string) $request->getIPAddress() : null,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        } catch (Throwable $e) {
            log_message('error', 'Failed to write admin log: {msg}', ['msg' => $e->getMessage()]);
        }
    }
}
