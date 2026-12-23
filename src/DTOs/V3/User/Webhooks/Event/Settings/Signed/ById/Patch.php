<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\Signed\ById;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    #[Required]
    public bool $enabled;
}
