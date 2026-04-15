<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\User;
use App\Mail\MaintenanceAlert;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MaintenanceController extends Controller
{
    /**
     * Tampilkan daftar aset yang membutuhkan maintenance
     */
    public function index()
    {
        $asetPending = Aset::where('maintenance_status', 'pending')
            ->with(['barang', 'ruangan', 'kondisi'])
            ->orderBy('next_maintenance')
            ->get();

        $asetUrgent = Aset::where('maintenance_status', 'urgent')
            ->with(['barang', 'ruangan', 'kondisi'])
            ->orderBy('next_maintenance')
            ->get();

        $asetNormal = Aset::where('maintenance_status', 'normal')
            ->with(['barang', 'ruangan', 'kondisi'])
            ->limit(10)
            ->get();

        return view('maintenance.index', compact('asetPending', 'asetUrgent', 'asetNormal'));
    }

    /**
     * Tampilkan halaman schedule maintenance
     */
    public function schedule()
    {
        $aset = Aset::with(['barang', 'ruangan', 'kondisi'])->get();
        return view('maintenance.schedule', compact('aset'));
    }

    /**
     * Update jadwal maintenance untuk aset
     */
    public function updateSchedule(Request $request, $id)
    {
        $request->validate([
            'next_maintenance' => 'required|date',
            'maintenance_notes' => 'nullable|string',
            'send_email' => 'nullable|boolean',
        ]);

        $aset = Aset::findOrFail($id);
        
        $nextDate = Carbon::parse($request->next_maintenance);
        $now = Carbon::now();
        
        // Tentukan status berdasarkan jarak waktu
        $daysUntilMaintenance = $now->diffInDays($nextDate);
        $status = 'normal';
        
        if ($daysUntilMaintenance <= 7) {
            $status = 'urgent';
        } elseif ($daysUntilMaintenance <= 30) {
            $status = 'pending';
        }

        $aset->update([
            'next_maintenance' => $nextDate,
            'maintenance_status' => $status,
            'maintenance_notes' => $request->maintenance_notes,
        ]);

        // Send email notification if urgent/pending dan request kirim email
        if (($status === 'urgent' || $status === 'pending' || $request->send_email) && config('mail.from.address')) {
            $this->sendMaintenanceEmail($aset, $status);
        }

        return redirect()->back()->with('success', 'Jadwal maintenance diperbarui' . ($status === 'urgent' ? ' dan notifikasi email dikirim' : ''));
    }

    /**
     * Tandai maintenance sebagai selesai
     */
    public function complete(Request $request, $id)
    {
        $request->validate([
            'cost' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $aset = Aset::findOrFail($id);

        // Tentukan jadwal maintenance berikutnya (3 bulan dari sekarang)
        $nextMaintenance = Carbon::now()->addMonths(3);

        $aset->update([
            'last_maintenance' => Carbon::now(),
            'next_maintenance' => $nextMaintenance,
            'maintenance_status' => 'normal',
            'maintenance_notes' => $request->notes ? $aset->maintenance_notes . "\n[SELESAI] " . $request->notes : $aset->maintenance_notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Maintenance berhasil dicatat',
            'data' => $aset
        ]);
    }

    /**
     * Get maintenance alerts untuk API
     */
    public function getAlerts()
    {
        $urgent = Aset::where('maintenance_status', 'urgent')
            ->with(['barang', 'ruangan', 'kondisi'])
            ->count();

        $pending = Aset::where('maintenance_status', 'pending')
            ->with(['barang', 'ruangan', 'kondisi'])
            ->count();

        $asetList = Aset::whereIn('maintenance_status', ['urgent', 'pending'])
            ->with(['barang', 'ruangan', 'kondisi'])
            ->orderBy('next_maintenance')
            ->limit(5)
            ->get();

        return response()->json([
            'urgent_count' => $urgent,
            'pending_count' => $pending,
            'total_alerts' => $urgent + $pending,
            'recent_alerts' => $asetList
        ]);
    }

    /**
     * Send maintenance alert email to admins
     */
    private function sendMaintenanceEmail(Aset $aset, string $status)
    {
        try {
            // Get all admins to send email
            $admins = User::where('role', 'admin')->get();

            foreach ($admins as $admin) {
                Mail::to($admin->email)->send(new MaintenanceAlert($aset, $status));
            }

            return true;
        } catch (\Exception $e) {
            \Log::error('Maintenance email error: '.$e->getMessage());
            return false;
        }
    }
}

