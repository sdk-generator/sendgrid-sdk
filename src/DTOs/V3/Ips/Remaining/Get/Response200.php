<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Remaining\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListRemainingIpCountResponse200Results;

final class Response200 extends DTO
{
    #[Required]
    public ListRemainingIpCountResponse200Results $results;
}
