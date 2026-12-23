<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListIpPoolResponse200Result;

final class ListIpPoolResponse200 extends DTO
{
    public ListIpPoolResponse200Metadata $_metadata;

    public ListIpPoolResponse200Result $result;
}
