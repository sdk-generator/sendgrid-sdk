<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse200Result;
use \SendGridSDK\DTOs\IpProvisioningPagination;

final class Response200 extends DTO
{
    #[Required]
    public IpProvisioningPagination $pages;

    #[Required]
    public ListAccountIpsResponse200Result $result;
}
