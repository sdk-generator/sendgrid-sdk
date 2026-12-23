<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListRemainingIpCountResponse200Results;

final class ListRemainingIpCountResponse200 extends DTO
{
    #[Required]
    public ListRemainingIpCountResponse200Results $results;
}
