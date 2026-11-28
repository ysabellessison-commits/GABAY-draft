<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;

class DatabaseController extends Controller
{
    private const TABLES = [
        'students', 'referrals', 'appointments', 'calendar_events',
        'mental_health_resources', 'field_options', 'audit_logs', 'users',
    ];

    public function index()
    {
        $tables = collect(self::TABLES)->mapWithKeys(fn ($t) => [$t => DB::table($t)->count()]);

        return view('admin.database', ['tables' => $tables]);
    }

    public function export(string $table)
    {
        abort_unless(in_array($table, self::TABLES, true), 404);
        AuditLog::record('database.export', $table);

        // Never export password hashes or session tokens.
        $query = $table === 'users'
            ? DB::table('users')->select('id', 'name', 'email', 'role', 'is_active', 'created_at')
            : DB::table($table);

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            $header = false;
            foreach ($query->orderBy('id')->cursor() as $row) {
                $row = (array) $row;
                if (! $header) {
                    fputcsv($out, array_keys($row));
                    $header = true;
                }
                fputcsv($out, $row);
            }
            fclose($out);
        }, "gabay-{$table}-".now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }
}
