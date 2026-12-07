<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Clinic;
use App\Services\Bpjs\BpjsBridgingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BpjsBridgingController extends Controller
{
    public function __construct(
        protected BpjsBridgingService $bpjsService
    ) {}

    public function index(Request $request): View
    {
        $checkResult = null;
        $sepResult = session('sepResult');
        $syncResult = session('syncResult');

        if ($request->filled('identifier')) {
            $checkResult = $this->bpjsService->checkPeserta($request->input('identifier'));
            AuditLog::record('BPJS_CHECK', null, [], ['identifier' => $request->input('identifier')]);
        }

        $clinics = Clinic::where('is_active', true)->get();

        return view('admin.bpjs.index', compact('checkResult', 'sepResult', 'syncResult', 'clinics'));
    }

    public function createSep(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_kartu' => ['required', 'string'],
            'nama_peserta' => ['required', 'string'],
            'jenis_pelayanan' => ['required', 'string'],
            'poli' => ['required', 'string'],
            'diagnosa' => ['required', 'string'],
            'faskes_perujuk' => ['nullable', 'string'],
            'catatan' => ['nullable', 'string'],
        ]);

        $sep = $this->bpjsService->generateSep($validated);

        AuditLog::record('SEP_GENERATED', null, [], [
            'no_sep' => $sep['sep']['noSep'],
            'no_kartu' => $validated['no_kartu']
        ]);

        return redirect()->route('admin.bpjs.index')
            ->with('success', 'Surat Eligibilitas Peserta (SEP) berhasil diterbitkan!')
            ->with('sepResult', $sep['sep']);
    }

    public function syncMobileJkn(Request $request): RedirectResponse
    {
        $sync = $this->bpjsService->syncMobileJkn();

        AuditLog::record('BPJS_SYNC_MOBILE_JKN', null, [], ['total_poliklinik' => $sync['total_poliklinik']]);

        return redirect()->route('admin.bpjs.index')
            ->with('success', 'Katalog kuota poliklinik berhasil disinkronisasi ke sistem BPJS Mobile JKN!')
            ->with('syncResult', $sync);
    }
}
