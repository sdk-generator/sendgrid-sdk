<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AccountProvisioningCatalogCatalog;

final class AccountProvisioningCatalog extends DTO
{
    #[Required]
    public AccountProvisioningCatalogCatalog $catalog;
}
