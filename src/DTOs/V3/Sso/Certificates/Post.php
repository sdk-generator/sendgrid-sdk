<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Sso\Certificates;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public bool $enabled;

    #[Required]
    public string $integration_id;

    #[Required]
    public string $public_certificate;
}
