<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Drop unused nnjeim/world module tables and tracking records.
     */
    public function up(): void
    {
        $modules = ['timezones', 'currencies', 'languages'];

        foreach ($modules as $module) {
            $table = config("world.migrations.{$module}.table_name", $module);
            Schema::dropIfExists($table);
        }

        $trackingTable = config('world.migrations.data_records.table_name', 'world_data_records');
        if (Schema::hasTable($trackingTable)) {
            DB::connection(config('world.connection'))
                ->table($trackingTable)
                ->whereIn('module', $modules)
                ->delete();
        }
    }

    /**
     * Re-enable modules in config/world.php and run world:install to restore.
     */
    public function down(): void
    {
        // Managed by nnjeim/world when modules are re-enabled.
    }
};
