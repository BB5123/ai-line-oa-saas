<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Tenant selector header
    |--------------------------------------------------------------------------
    |
    | The header only *selects* a tenant; it never authorises one. A selected
    | tenant must always match an ACTIVE membership of the authenticated user,
    | otherwise the request is denied with 403 (TI-01, DAB-1.0 §5).
    |
    */

    'header' => env('TENANT_HEADER', 'X-Tenant-Id'),

];
