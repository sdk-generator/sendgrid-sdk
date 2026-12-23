<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\AlertsType;

final class UpdateAlertResponse200 extends DTO
{
    #[Required]
    public int $created_at;

    #[Required]
    public string $email_to;

    public string $frequency;

    #[Required]
    public int $id;

    public int $percentage;

    #[Required]
    public AlertsType $type;

    #[Required]
    public int $updated_at;
}
