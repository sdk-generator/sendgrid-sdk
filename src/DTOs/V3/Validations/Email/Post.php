<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Validations\Email;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public string $email;

    public string $source;
}
