<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Ips\ById\Validate\Post\Response200;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\Whitelabel\Ips\ById\Validate\Post\Response200\ValidationResults\ARecord;

final class ValidationResults extends DTO
{
    public ARecord $a_record;
}
