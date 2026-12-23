<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse200Accounts;

final class ListAccountResponse200 extends DTO
{
    public ListAccountResponse200Accounts $accounts;

    public AccountProvisioningPagination $pages;
}
