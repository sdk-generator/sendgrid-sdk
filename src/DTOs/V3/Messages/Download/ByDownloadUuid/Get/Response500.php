<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\Download\ByDownloadUuid\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DownloadCsvResponse500Errors;

final class Response500 extends DTO
{
    public DownloadCsvResponse500Errors $errors;
}
