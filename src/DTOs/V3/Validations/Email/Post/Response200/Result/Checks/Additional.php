<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Validations\Email\Post\Response200\Result\Checks;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Additional extends DTO
{
    #[Required]
    public bool $has_known_bounces;

    #[Required]
    public bool $has_suspected_bounces;
}
