<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AccountProvisioningAccountArray;
use \SendGridSDK\DTOs\AccountProvisioningPagination;

final class Response200 extends DTO
{
    public AccountProvisioningAccountArray $accounts;

    public AccountProvisioningPagination $pages;
}
