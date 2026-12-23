<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateAddressWhitelistResponse401ErrorsItem extends DTO
{
    public string $error_id;

    public ?string $field;

    #[Required]
    public string $message;

    public string $parameter;
}
