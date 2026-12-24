<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CpanelMigrationController extends Controller
{
    public function index(): View
    {
        $dbConnection = config('database.default');
        $dbName = config("database.connections.{$dbConnection}.database");
        $dbConnected = false;
        $appliedMigrations = collect();
        $dbError = null;

        try {
            DB::connection()->getPdo();
            $dbConnected = true;

            if (Schema::hasTable('migrations')) {
                $appliedMigrations = DB::table('migrations')
                    ->orderByDesc('id')
                    ->get();
            }
        } catch (\Throwable $e) {
            $dbError = $e->getMessage();
        }

        return view('cpanel.migrations', compact(
            'dbConnection',
            'dbName',
            'dbConnected',
            'appliedMigrations',
            'dbError'
        ));
    }

    public function run(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'access_key' => ['required', 'string'],
            'action' => ['required', 'in:migrate,seed,storage_link'],
        ]);

        $expectedKey = (string) config('services.cpanel.migration_key');

        if (! hash_equals($expectedKey, $data['access_key'])) {
            return back()->withErrors(['access_key' => 'Invalid cPanel migration access key.']);
        }

        try {
            match ($data['action']) {
                'migrate' => Artisan::call('migrate', ['--force' => true]),
                'seed' => Artisan::call('db:seed', ['--force' => true]),
                'storage_link' => Artisan::call('storage:link'),
            };

            $output = trim(Artisan::output()) ?: 'Command completed successfully.';

            return back()->with('migration_output', $output);
        } catch (\Throwable $e) {
            return back()->withErrors(['migration_error' => 'Command failed: ' . $e->getMessage()]);
        }
    }
}
