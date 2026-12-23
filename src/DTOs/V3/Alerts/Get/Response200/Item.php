<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Alerts\Get\Response200;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\AlertsType1;

final class Item extends DTO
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
    public AlertsType1 $type;

    public int $updated_at;
}
