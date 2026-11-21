<?php

namespace App\Domain\Identity\Enums;

enum RoleArea: string
{
    case Tenant = 'tenant';
    case Platform = 'platform';
}
