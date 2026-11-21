<?php

namespace App\Domain\Authorization\Enums;

enum PermissionScope: string
{
    case Tenant = 'tenant';
    case Bot = 'tenant/bot';
    case Conversation = 'tenant/conversation';
    case Platform = 'platform';
    case SupportGrant = 'support_grant';
    case Sensitive = 'sensitive';
    case ExportField = 'export_field';
    case EntitlementState = 'entitlement_state';

    public function isObjectScoped(): bool
    {
        return in_array($this, [self::Bot, self::Conversation, self::ExportField], true);
    }
}
