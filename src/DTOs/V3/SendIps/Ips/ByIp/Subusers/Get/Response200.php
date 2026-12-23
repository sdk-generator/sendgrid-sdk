<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Subusers\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Subusers\Get\Response200\Metadata;

final class Response200 extends DTO
{
    public Metadata $_metadata;

    public Strings $result;
}
