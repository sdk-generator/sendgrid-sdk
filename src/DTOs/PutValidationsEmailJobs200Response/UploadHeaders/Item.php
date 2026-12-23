<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\PutValidationsEmailJobs200Response\UploadHeaders;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $header;

    public string $value;
}
