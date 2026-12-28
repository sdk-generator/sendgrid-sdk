<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Patch\Response500\Errors;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $error_id;

    public ?string $field;

    #[Required]
    public string $message;

    public string $parameter;
}
