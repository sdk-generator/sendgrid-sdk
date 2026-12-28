<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Alerts;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\AlertsType;

final class Post extends DTO
{
    #[Required, NullableField]
    public ?string $email_to;

    public string $frequency;

    public int $percentage;

    #[Required]
    public AlertsType $type;
}
