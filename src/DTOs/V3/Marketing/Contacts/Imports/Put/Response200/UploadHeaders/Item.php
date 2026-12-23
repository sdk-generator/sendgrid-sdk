<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Imports\Put\Response200\UploadHeaders;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $header;

    #[Required]
    public string $value;
}
