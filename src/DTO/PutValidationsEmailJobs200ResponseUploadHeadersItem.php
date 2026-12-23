<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PutValidationsEmailJobs200ResponseUploadHeadersItem extends DTO
{
    public string $header;

    public string $value;
}
