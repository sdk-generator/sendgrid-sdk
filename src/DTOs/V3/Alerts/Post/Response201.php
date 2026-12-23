<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Alerts\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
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
    public string $type;

    #[Required]
    public int $updated_at;
}
