<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ImportContactResponse200UploadHeadersItem extends DTO
{
    #[Required]
    public string $header;

    #[Required]
    public string $value;
}
