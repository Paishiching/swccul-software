<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;

class SyncPermissions extends Command
{
    protected $signature = 'permissions:sync';
    protected $description = 'Backend er shob named route theke permission auto create kore';

    // Ei route gulo shob authenticated backend user access korte parbe, permission lagbe na
    protected array $exempt = [
        'backend.dashboard',
    ];

    public function handle()
    {
        $routes = Route::getRoutes();
        $synced = 0;

        foreach ($routes as $route) {
            $name = $route->getName();

            if (!$name || !str_starts_with($name, 'backend.')) {
                continue;
            }

            if (in_array($name, $this->exempt)) {
                continue;
            }

            $permission = Permission::firstOrCreate([
                'name' => $name,
                'guard_name' => 'web',
            ]);

            if ($permission->wasRecentlyCreated) {
                $this->line("Created: {$name}");
                $synced++;
            }
        }

        $this->info("Sync complete. {$synced} notun permission create hoise.");
    }
}
