<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Permission Enforcement (kill switch)
    |--------------------------------------------------------------------------
    |
    | When false, every permission check is DENIED (fail-closed). A kill switch
    | must not open the system. See docs/stage0/STAGE0_SPEC.md section 4
    | (DEC-STAGE0-01, pending PO sign-off).
    |
    */

    'enforce' => (bool) env('PERMISSIONS_ENFORCE', true),

];
