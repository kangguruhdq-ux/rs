<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Backup;
use App\Services\BackupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupController extends Controller
{
    public function __construct(protected BackupService $backupService) {}

    public function index(): View
    {
        $backups = Backup::with('createdBy')->latest()->paginate(10);
        return view('superadmin.backup.index', compact('backups'));
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $backup = $this->backupService->createDatabaseBackup(Auth::user(), $request->input('notes'));
            return back()->with('success', "Cadangan database ({$backup->backup_code}) berhasil dibuat.");
        } catch (\Throwable $e) {
            return back()->withErrors(['backup' => $e->getMessage()]);
        }
    }

    public function verify(Backup $backup): RedirectResponse
    {
        $isValid = $this->backupService->verifyBackup($backup);

        if ($isValid) {
            return back()->with('success', "Integritas berkas backup {$backup->backup_code} valid (Checksum SHA-256 terverifikasi).");
        }

        return back()->withErrors(['backup' => "Verifikasi berkas {$backup->backup_code} gagal. Berkas rusak atau hilang."]);
    }

    public function download(Backup $backup): StreamedResponse
    {
        if (! Storage::disk('local')->exists($backup->path)) {
            abort(404, 'Berkas backup tidak ditemukan di penyimpanan privat.');
        }

        return Storage::disk('local')->download($backup->path, $backup->filename, [
            'Content-Type' => 'application/sql',
        ]);
    }

    public function destroy(Backup $backup): RedirectResponse
    {
        $this->backupService->deleteBackup($backup, Auth::user());
        return back()->with('success', "Berkas backup {$backup->backup_code} berhasil dihapus.");
    }
}
