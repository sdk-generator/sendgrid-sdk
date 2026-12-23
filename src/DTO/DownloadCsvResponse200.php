<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DownloadCsvResponse200 extends DTO
{
    #[Required]
    public string $presigned_url;
}
