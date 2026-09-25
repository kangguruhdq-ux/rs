<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HealthController extends Controller
{
    public function index(): View
    {
        // 1. Database Check
        $dbStatus = false;
        $dbLatency = 0;
        try {
            $start = microtime(true);
            DB::select('SELECT 1');
            $dbLatency = round((microtime(true) - $start) * 1000, 2);
            $dbStatus = true;
        } catch (\Throwable $e) {
            $dbStatus = false;
        }

        // 2. Storage Check
        $publicStorageWritable = false;
        $privateStorageWritable = false;
        try {
            Storage::disk('public')->put('.health_test', 'ok');
            $publicStorageWritable = Storage::disk('public')->get('.health_test') === 'ok';
            Storage::disk('public')->delete('.health_test');

            Storage::disk('local')->put('.health_test', 'ok');
            $privateStorageWritable = Storage::disk('local')->get('.health_test') === 'ok';
            Storage::disk('local')->delete('.health_test');
        } catch (\Throwable $e) {
            // failed
        }

        // 3. Queue & Jobs Check
        $pendingJobs = DB::table('jobs')->count();
        $failedJobs = DB::table('failed_jobs')->count();

        // 4. System info
        $systemInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug'),
            'timezone' => config('app.timezone'),
            'current_time' => now()->format('Y-m-d H:i:s T'),
            'db_connection' => config('database.default'),
            'queue_driver' => config('queue.default'),
            'cache_driver' => config('cache.default'),
        ];

        return view('superadmin.health', compact(
            'dbStatus',
            'dbLatency',
            'publicStorageWritable',
            'privateStorageWritable',
            'pendingJobs',
            'failedJobs',
            'systemInfo'
        ));
    }
}
