<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Exports\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\McContactsMetadata;

final class Response202 extends DTO
{
    #[Required]
    public McContactsMetadata $_metadata;

    public string $id;
}
