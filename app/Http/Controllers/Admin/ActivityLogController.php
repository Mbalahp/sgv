<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\View\View;

/** Fornece o histórico de auditoria para consulta administrativa. */
class ActivityLogController extends Controller
{
    /**
     * Mostra as atividades mais recentes com o ator carregado em conjunto.
     *
     * A paginação limita o volume apresentado e evita carregar todo o histórico
     * de uma vez; os registos sem utilizador continuam visíveis para preservar auditoria.
     */
    public function index(): View
    {
        $activities = ActivityLog::query()
            ->with('user')
            ->latest('id')
            ->paginate(25);

        return view('admin.activityLogs.list.index', compact('activities'));
    }
}
