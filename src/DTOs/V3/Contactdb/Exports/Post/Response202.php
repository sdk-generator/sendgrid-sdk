<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Exports\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\LmcContactdbMetadata;

final class Response202 extends DTO
{
    #[Required]
    public LmcContactdbMetadata $_metadata;

    public string $id;
}
