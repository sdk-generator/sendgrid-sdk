<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListIpResponse200Result;

final class ListIpResponse200 extends DTO
{
    public ListIpResponse200Metadata $_metadata;

    public ListIpResponse200Result $result;
}
