<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateSignedEventWebhookBody extends DTO
{
    #[Required]
    public bool $enabled;
}
