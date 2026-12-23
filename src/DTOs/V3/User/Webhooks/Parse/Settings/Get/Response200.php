<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListParseSettingResponse200Result;

final class Response200 extends DTO
{
    public ListParseSettingResponse200Result $result;
}
