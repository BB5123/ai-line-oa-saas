<?php

namespace App\Domain\Identity\Enums;

enum RoleKey: string
{
    case Owner = 'owner';
    case TenantAdmin = 'tenant_admin';
    case BotManager = 'bot_manager';
    case Agent = 'agent';
    case Viewer = 'viewer';
    case PlatformSuperAdmin = 'platform_super_admin';
    case PlatformOperations = 'platform_operations';
    case PlatformFinance = 'platform_finance';
    case PlatformSupport = 'platform_support';

    public function area(): RoleArea
    {
        return match ($this) {
            self::Owner,
            self::TenantAdmin,
            self::BotManager,
            self::Agent,
            self::Viewer => RoleArea::Tenant,
            self::PlatformSuperAdmin,
            self::PlatformOperations,
            self::PlatformFinance,
            self::PlatformSupport => RoleArea::Platform,
        };
    }

    public function isTenantRole(): bool
    {
        return $this->area() === RoleArea::Tenant;
    }
}
