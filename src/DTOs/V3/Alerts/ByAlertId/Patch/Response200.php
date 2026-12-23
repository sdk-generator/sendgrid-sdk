<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Alerts\ByAlertId\Patch;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\Type3;

final class Response200 extends DTO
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
    public Type3 $type;

    #[Required]
    public int $updated_at;
}
