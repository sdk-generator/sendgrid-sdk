<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListIpAssignedToIpPoolResponse200Result;

final class ListIpAssignedToIpPoolResponse200 extends DTO
{
    public ListIpAssignedToIpPoolResponse200Metadata $_metadata;

    public ListIpAssignedToIpPoolResponse200Result $result;
}
