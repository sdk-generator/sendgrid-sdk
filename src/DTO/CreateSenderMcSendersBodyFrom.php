<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateSenderMcSendersBodyFrom extends DTO
{
    #[Required]
    public string $email;

    #[Required]
    public string $name;
}
