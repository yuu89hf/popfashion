<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminLogModel;
use App\Services\AdminLogService;

class LogController extends BaseController
{
    public function index(): string
    {
        $action     = (string) ($this->request->getGet('action') ?: '');
        $entityType = (string) ($this->request->getGet('entity') ?: '');

        if ($action !== '' && ! isset(AdminLogService::ACTION_META[$action])) {
            $action = '';
        }
        if ($entityType !== '' && ! isset(AdminLogService::ENTITY_LABELS[$entityType])) {
            $entityType = '';
        }

        $logModel = new AdminLogModel();

        return view('admin/logs/index', $this->sharedViewData([
            'title'        => 'Log Aktivitas Admin - Pop Fashion Console',
            'activeMenu'   => 'logs',
            'logs'         => $logModel->getFiltered($action ?: null, $entityType ?: null),
            'activeAction' => $action,
            'activeEntity' => $entityType,
            'actionMeta'   => AdminLogService::ACTION_META,
            'entityLabels' => AdminLogService::ENTITY_LABELS,
        ]));
    }
}
