<?php

namespace App\Domain\Authorization\Enums;

enum PermissionArea: string
{
    case Tenant = 'tenant';
    case Platform = 'platform';
}
