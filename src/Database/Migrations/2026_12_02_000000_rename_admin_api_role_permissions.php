<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The old permission prefixes and the ones under Settings → API that replace them.
     */
    protected const PREFIXES = [
        'settings.api_tokens' => 'settings.api.tokens',
        'settings.api_sessions' => 'settings.api.sessions',
        'settings.api_audit' => 'settings.api.audit',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->rewrite(self::PREFIXES, fn (array $permissions) => preg_grep('/^settings\.api\./', $permissions)
            ? array_merge($permissions, ['settings', 'settings.api'])
            : $permissions);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->rewrite(array_flip(self::PREFIXES), fn (array $permissions) => array_diff($permissions, ['settings.api']));
    }

    /**
     * Rename the permission prefixes of every role that holds one of them.
     */
    protected function rewrite(array $prefixes, Closure $adjust): void
    {
        foreach (DB::table('roles')->whereNotNull('permissions')->get(['id', 'permissions']) as $role) {
            $permissions = json_decode($role->permissions, true);

            if (! is_array($permissions)) {
                continue;
            }

            $renamed = array_map(fn (string $permission) => $this->rename($permission, $prefixes), $permissions);

            if ($renamed === $permissions) {
                continue;
            }

            DB::table('roles')
                ->where('id', $role->id)
                ->update(['permissions' => json_encode(array_values(array_unique($adjust($renamed))))]);
        }
    }

    /**
     * The new name of one permission, or the permission itself when it is not renamed.
     */
    protected function rename(string $permission, array $prefixes): string
    {
        foreach ($prefixes as $from => $to) {
            if (
                $permission === $from
                || str_starts_with($permission, $from.'.')
            ) {
                return $to.substr($permission, strlen($from));
            }
        }

        return $permission;
    }
};
