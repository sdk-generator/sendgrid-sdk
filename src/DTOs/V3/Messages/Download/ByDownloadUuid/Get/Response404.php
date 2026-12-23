<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\Download\ByDownloadUuid\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DownloadCsvResponse404Errors;

final class Response404 extends DTO
{
    public DownloadCsvResponse404Errors $errors;
}
