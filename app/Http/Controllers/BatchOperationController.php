<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use Illuminate\Http\Request;

class BatchOperationController extends Controller
{
    /**
     * Show batch operations page
     */
    public function index()
    {
        return view('batch-ops.index');
    }

    /**
     * Update multiple assets
     */
    public function updateMultiple(Request $request)
    {
        $request->validate([
            'aset_ids' => 'required|array|min:1',
            'operation' => 'required|in:status,kondisi,ruangan,delete'
        ]);

        $ids = $request->input('aset_ids');
        $operation = $request->input('operation');
        $value = $request->input('value');

        try {
            $count = 0;

            $asets = Aset::whereIn('id', $ids)->get();

            foreach ($asets as $aset) {
                $old_values = [
                    'status' => $aset->status,
                    'kondisi_id' => $aset->kondisi_id,
                    'ruangan_id' => $aset->ruangan_id
                ];

                if ($operation === 'status') {
                    $aset->update(['status' => $value]);
                } elseif ($operation === 'kondisi') {
                    $aset->update(['kondisi_id' => $value]);
                } elseif ($operation === 'ruangan') {
                    $aset->update(['ruangan_id' => $value]);
                } elseif ($operation === 'delete') {
                    $aset->delete();
                }

                // Log activity
                $this->logActivity(auth()->id(), 'batch_updated', Aset::class, $aset->id, [
                    'operation' => $operation,
                    'old' => $old_values,
                    'new' => $aset->toArray()
                ]);

                $count++;
            }

            return back()->with([
                'success' => true,
                'message' => "Berhasil update $count aset"
            ]);

        } catch (\Exception $e) {
            return back()->with([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get selected assets preview
     */
    public function preview(Request $request)
    {
        $ids = $request->input('ids', []);
        $asets = Aset::whereIn('id', $ids)
            ->with(['barang', 'kondisi', 'ruangan'])
            ->get();

        return response()->json([
            'count' => $asets->count(),
            'items' => $asets
        ]);
    }

    /**
     * Log activity helper
     */
    private function logActivity($userId, $action, $model, $modelId, $changes)
    {
        \App\Models\ActivityLog::create([
            'user_id' => $userId,
            'action' => $action,
            'model' => class_basename($model),
            'model_id' => $modelId,
            'changes' => $changes,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
