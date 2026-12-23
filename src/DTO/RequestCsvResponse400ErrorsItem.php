<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class RequestCsvResponse400ErrorsItem extends DTO
{
    public string $message;
}
