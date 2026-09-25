<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Backup;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class BackupService
{
    /**
     * Create a structured SQL / JSON backup archive of the database
     */
    public function createDatabaseBackup(User $creator, ?string $notes = null): Backup
    {
        $timestamp = date('Ymd_His');
        $backupCode = 'BAK-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $filename = "backup_web_rumahsakit_{$timestamp}_{$backupCode}.sql";
        $relativePath = "backups/{$filename}";

        $driver = DB::connection()->getDriverName();
        $tableCount = 0;

        $sqlContent = "-- SKAGATA HOSPITAL DATABASE BACKUP\n";
        $sqlContent .= "-- Generated at: " . now()->toIso8601String() . "\n";
        $sqlContent .= "-- Creator: {$creator->name} ({$creator->username})\n";
        $sqlContent .= "-- Backup Code: {$backupCode}\n\n";
        $sqlContent .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        if ($driver === 'sqlite') {
            $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
            foreach ($tables as $tableObj) {
                $tableName = $tableObj->name;
                $tableCount++;

                $createSql = DB::select("SELECT sql FROM sqlite_master WHERE type='table' AND name = ?", [$tableName]);
                $sqlContent .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                if (!empty($createSql) && isset($createSql[0]->sql)) {
                    $sqlContent .= $createSql[0]->sql . ";\n\n";
                }

                $rows = DB::table($tableName)->get();
                if ($rows->count() > 0) {
                    foreach ($rows as $row) {
                        $rowArray = (array) $row;
                        $columns = array_map(fn($col) => "`{$col}`", array_keys($rowArray));
                        $values = array_map(function ($val) {
                            if (is_null($val)) {
                                return 'NULL';
                            }
                            return "'" . addslashes((string) $val) . "'";
                        }, array_values($rowArray));

                        $sqlContent .= "INSERT INTO `{$tableName}` (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";
                    }
                    $sqlContent .= "\n";
                }
            }
        } else {
            // MySQL
            $tables = DB::select('SHOW TABLES');
            $dbName = config('database.connections.mysql.database', 'web_rumahsakit');
            $keyName = "Tables_in_{$dbName}";

            foreach ($tables as $tableObj) {
                $tableName = $tableObj->$keyName ?? null;
                if (! $tableName) {
                    continue;
                }
                $tableCount++;

                // Create table syntax
                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
                $sqlContent .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                $sqlContent .= $createTable[0]->{'Create Table'} . ";\n\n";

                // Table data
                $rows = DB::table($tableName)->get();
                if ($rows->count() > 0) {
                    foreach ($rows as $row) {
                        $rowArray = (array) $row;
                        $columns = array_map(fn($col) => "`{$col}`", array_keys($rowArray));
                        $values = array_map(function ($val) {
                            if (is_null($val)) {
                                return 'NULL';
                            }
                            return "'" . addslashes((string) $val) . "'";
                        }, array_values($rowArray));

                        $sqlContent .= "INSERT INTO `{$tableName}` (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";
                    }
                    $sqlContent .= "\n";
                }
            }
        }

        $sqlContent .= "SET FOREIGN_KEY_CHECKS=1;\n";

        // Save to private disk
        Storage::disk('local')->put($relativePath, $sqlContent);
        $fileSize = Storage::disk('local')->size($relativePath);
        $checksum = hash('sha256', $sqlContent);

        $backup = Backup::create([
            'backup_code' => $backupCode,
            'filename' => $filename,
            'path' => $relativePath,
            'file_size' => $fileSize,
            'checksum' => $checksum,
            'file_count' => $tableCount,
            'created_by' => $creator->id,
            'status' => Backup::STATUS_COMPLETED,
            'notes' => $notes ?: 'Backup rutin sistem database',
        ]);

        AuditLog::record('BACKUP_CREATED', $backup, null, [
            'backup_code' => $backupCode,
            'filename' => $filename,
            'file_size' => $fileSize,
            'tables' => $tableCount,
        ], $creator->id);

        return $backup;
    }

    /**
     * Verify backup integrity using SHA-256 checksum
     */
    public function verifyBackup(Backup $backup): bool
    {
        if (! Storage::disk('local')->exists($backup->path)) {
            $backup->update(['status' => Backup::STATUS_FAILED]);
            return false;
        }

        $content = Storage::disk('local')->get($backup->path);
        $computed = hash('sha256', $content);

        $isValid = hash_equals($backup->checksum, $computed);
        if ($isValid) {
            $backup->update(['status' => Backup::STATUS_VERIFIED]);
        } else {
            $backup->update(['status' => Backup::STATUS_FAILED]);
        }

        return $isValid;
    }

    /**
     * Delete backup safely from storage and database
     */
    public function deleteBackup(Backup $backup, User $actor): void
    {
        if (Storage::disk('local')->exists($backup->path)) {
            Storage::disk('local')->delete($backup->path);
        }

        AuditLog::record('BACKUP_DELETED', $backup, [
            'backup_code' => $backup->backup_code,
            'filename' => $backup->filename,
        ], null, $actor->id);

        $backup->delete();
    }
}
