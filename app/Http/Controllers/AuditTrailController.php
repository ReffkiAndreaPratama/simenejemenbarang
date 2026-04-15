<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditTrailController extends Controller
{
    /**
     * Show audit trail
     */
    public function index()
    {
        $logs = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 50, 1, [
            'path' => request()->url()
        ]); // Fake empty paginator

        $users = User::all();
        $models = ['Aset', 'Barang', 'BarangMasuk', 'BarangKeluar'];
        $actions = ['created', 'updated', 'deleted'];

        return view('audit-trail.index', [
            'logs' => $logs,
            'users' => $users,
            'models' => $models,
            'actions' => $actions,
        ]);
    }

    /**
     * Filter audit trail
     */
    public function filter(Request $request)
    {
        $logs = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 50, 1, [
            'path' => request()->url()
        ]);

        return view('audit-trail.index', [
            'logs' => $logs,
            'filters' => $request->all(),
            'users' => User::all(),
            'models' => ['Aset', 'Barang', 'BarangMasuk', 'BarangKeluar'],
            'actions' => ['created', 'updated', 'deleted'],
        ]);
    }

    /**
     * Show detail log
     */
    public function show($id)
    {
        $log = ActivityLog::with('user')->findOrFail($id);

        return view('audit-trail.detail', ['log' => $log]);
    }
}
