<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateVerifiedSenderResponse400ErrorsItem extends DTO
{
    #[Required]
    public string $error_id;

    public string $field;

    #[Required]
    public string $message;
}
