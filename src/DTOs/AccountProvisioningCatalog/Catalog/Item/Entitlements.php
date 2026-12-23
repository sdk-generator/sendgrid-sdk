<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\AccountProvisioningCatalog\Catalog\Item;

use \SDKRuntime\Models\DTO;

final class Entitlements extends DTO
{
    public int $email_sends_max_monthly;

    public int $ip_count;

    public int $teammates_max_total;

    public int $users_max_total;
}
