<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use Illuminate\Http\Request;

class DisposalController extends Controller
{
    /**
     * Show disposal management page
     */
    public function index()
    {
        $disposals = Aset::whereIn('disposal_status', ['pending_disposal', 'disposed'])
            ->with(['barang', 'ruangan'])
            ->paginate(20);

        $active = Aset::where('disposal_status', 'active')->count();
        $pending = Aset::where('disposal_status', 'pending_disposal')->count();
        $disposed = Aset::where('disposal_status', 'disposed')->count();

        return view('disposal.index', [
            'disposals' => $disposals,
            'active' => $active,
            'pending' => $pending,
            'disposed' => $disposed,
        ]);
    }

    /**
     * Show disposal form
     */
    public function create($id)
    {
        $aset = Aset::findOrFail($id);

        return view('disposal.create', ['aset' => $aset]);
    }

    /**
     * Submit disposal request
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|min:10',
            'notes' => 'nullable|string',
        ]);

        $aset = Aset::findOrFail($id);

        $aset->update([
            'disposal_status' => 'pending_disposal',
            'disposal_reason' => $request->reason,
            'disposal_notes' => $request->notes,
        ]);

        // Log activity
        $this->logActivity(auth()->id(), 'disposal_requested', Aset::class, $aset->id, [
            'reason' => $request->reason,
            'status' => 'pending_disposal'
        ]);

        return redirect()->route('disposal.index')
            ->with('success', 'Permohonan disposal berhasil dibuat. Menunggu persetujuan...');
    }

    /**
     * Approve disposal
     */
    public function approve(Request $request, $id)
    {
        $aset = Aset::findOrFail($id);

        $aset->update([
            'disposal_status' => 'disposed',
            'disposed_at' => now(),
            'disposal_approval_by' => auth()->user()->name,
        ]);

        // Log activity
        $this->logActivity(auth()->id(), 'disposal_approved', Aset::class, $aset->id, [
            'status' => 'disposed',
            'approved_by' => auth()->user()->name
        ]);

        return back()->with('success', 'Aset berhasil didisposal!');
    }

    /**
     * Reject disposal
     */
    public function reject(Request $request, $id)
    {
        $aset = Aset::findOrFail($id);

        $aset->update([
            'disposal_status' => 'active',
            'disposal_reason' => null,
            'disposal_notes' => null,
            'disposal_approval_by' => null,
        ]);

        // Log activity
        $this->logActivity(auth()->id(), 'disposal_rejected', Aset::class, $aset->id, [
            'status' => 'active',
            'rejected_reason' => $request->input('rejection_reason')
        ]);

        return back()->with('success', 'Permohonan disposal ditolak!');
    }

    /**
     * Restore asset from disposal
     */
    public function restore($id)
    {
        $aset = Aset::findOrFail($id);

        $aset->update([
            'disposal_status' => 'active',
            'disposed_at' => null,
        ]);

        // Log activity
        $this->logActivity(auth()->id(), 'disposal_restored', Aset::class, $aset->id, [
            'old_status' => 'disposed',
            'new_status' => 'active'
        ]);

        return back()->with('success', 'Aset berhasil dipulihkan dari disposal!');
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
