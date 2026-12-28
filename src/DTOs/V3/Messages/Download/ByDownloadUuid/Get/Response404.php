<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\Download\ByDownloadUuid\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Messages\Download\ByDownloadUuid\Get\Response404\Errors;

final class Response404 extends DTO
{
    public Errors $errors;
}
