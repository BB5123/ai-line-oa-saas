<?php

namespace App\Domain\Authorization;

use Illuminate\Support\Facades\Log;

/**
 * Global permission kill switch (DEC-STAGE0-01, pending PO sign-off).
 *
 * Fail-closed by design: when enforcement is OFF, nothing is allowed. A kill switch
 * must never open the system. Callers receive `false` and must deny the action.
 *
 * The critical log line is emitted once per request. The guard is a static flag, so
 * in a long-running worker it is once per process.
 */
final class KillSwitch
{
    private static bool $offLogged = false;

    public function isEnforced(): bool
    {
        if ((bool) config('permissions.enforce', false)) {
            return true;
        }

        if (! self::$offLogged) {
            self::$offLogged = true;
            Log::critical('Permission enforcement is DISABLED (PERMISSIONS_ENFORCE=false). All permission checks are denied (fail-closed).');
        }

        return false;
    }
}
