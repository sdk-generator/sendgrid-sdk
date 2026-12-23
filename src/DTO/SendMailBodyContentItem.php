<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SendMailBodyContentItem extends DTO
{
    #[Required, Length(min: 1)]
    public string $type;

    #[Required, Length(min: 1)]
    public string $value;
}
