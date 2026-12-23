<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class ListSubUserAssignedToIpResponse200 extends DTO
{
    public ListSubUserAssignedToIpResponse200Metadata $_metadata;

    public Strings $result;
}
