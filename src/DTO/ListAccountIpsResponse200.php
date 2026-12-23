<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse200Result;

final class ListAccountIpsResponse200 extends DTO
{
    #[Required]
    public IpProvisioningPagination $pages;

    #[Required]
    public ListAccountIpsResponse200Result $result;
}
