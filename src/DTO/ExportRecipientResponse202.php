<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ExportRecipientResponse202 extends DTO
{
    #[Required]
    public LmcContactdbMetadata $_metadata;

    public string $id;
}
