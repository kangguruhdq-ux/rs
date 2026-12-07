<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditController extends Controller
{
    public function index(Request $request): View
    {
        $query = AuditLog::with('user')->latest('created_at');

        if ($action = $request->input('action')) {
            $query->where('action', 'LIKE', "%{$action}%");
        }

        if ($userId = $request->input('user_id')) {
            $query->where('user_id', $userId);
        }

        $totalLogs = AuditLog::count();
        $logs = $query->paginate(25)->withQueryString();

        return view('superadmin.audit.index', compact('logs', 'totalLogs'));
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->validate([
            'mode' => ['required', 'in:all,older_30,older_7'],
        ]);

        $actor = Auth::user();
        $mode = $request->input('mode');
        $deletedCount = 0;

        if ($mode === 'all') {
            $deletedCount = AuditLog::count();
            AuditLog::truncate();
            $msg = "Seluruh jejak audit ({$deletedCount} entri) berhasil dibersihkan.";
        } elseif ($mode === 'older_30') {
            $threshold = Carbon::now()->subDays(30);
            $deletedCount = AuditLog::where('created_at', '<', $threshold)->delete();
            $msg = "Log audit yang lebih lama dari 30 hari ({$deletedCount} entri) berhasil dibersihkan.";
        } elseif ($mode === 'older_7') {
            $threshold = Carbon::now()->subDays(7);
            $deletedCount = AuditLog::where('created_at', '<', $threshold)->delete();
            $msg = "Log audit yang lebih lama dari 7 hari ({$deletedCount} entri) berhasil dibersihkan.";
        }

        // Record a new single audit log documenting the purge
        AuditLog::record('AUDIT_LOGS_PURGED', null, null, [
            'mode' => $mode,
            'entries_removed' => $deletedCount,
            'purged_by' => $actor->username,
        ], $actor->id);

        $targetRoute = $request->routeIs('admin.*') ? route('admin.audit.index') : route('superadmin.audit.index');
        return redirect($targetRoute)->with('success', $msg);
    }

    public function export(Request $request): StreamedResponse
    {
        $query = AuditLog::with('user')->latest('created_at');

        if ($action = $request->input('action')) {
            $query->where('action', 'LIKE', "%{$action}%");
        }

        if ($userId = $request->input('user_id')) {
            $query->where('user_id', $userId);
        }

        $filename = 'audit-logs-' . date('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            
            // UTF-8 BOM for Excel compatibility
            fputs($handle, "\xEF\xBB\xBF");

            // CSV Header
            fputcsv($handle, [
                'ID',
                'Waktu (WIB)',
                'Aktor / User',
                'Peran (Role)',
                'Aksi / Event',
                'Tipe Objek (Auditable)',
                'ID Objek',
                'Data Sebelum (Old)',
                'Data Sesudah (New)',
                'Alamat IP',
                'User Agent',
            ]);

            $query->chunk(500, function ($logs) use ($handle) {
                foreach ($logs as $log) {
                    fputcsv($handle, [
                        $log->id,
                        $log->created_at->format('Y-m-d H:i:s'),
                        $log->user ? $log->user->name . ' (' . $log->user->username . ')' : 'Sistem / Anonim',
                        $log->user ? $log->user->role : '-',
                        $log->action,
                        $log->auditable_type ?? '-',
                        $log->auditable_id ?? '-',
                        json_encode($log->old_values, JSON_UNESCAPED_UNICODE),
                        json_encode($log->new_values, JSON_UNESCAPED_UNICODE),
                        $log->ip_address ?? '-',
                        $log->user_agent ?? '-',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
