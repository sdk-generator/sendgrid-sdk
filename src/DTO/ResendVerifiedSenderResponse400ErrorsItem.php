<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResendVerifiedSenderResponse400ErrorsItem extends DTO
{
    #[Required]
    public string $error_id;

    #[Required]
    public string $message;
}
