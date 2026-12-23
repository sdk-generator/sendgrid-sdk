<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListMailSettingResponse200Result;

final class Response200 extends DTO
{
    #[Required]
    public ListMailSettingResponse200Result $result;
}
