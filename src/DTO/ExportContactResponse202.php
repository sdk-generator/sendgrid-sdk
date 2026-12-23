<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ExportContactResponse202 extends DTO
{
    #[Required]
    public McContactsMetadata $_metadata;

    public string $id;
}
