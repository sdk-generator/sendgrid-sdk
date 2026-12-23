<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DownloadCsvResponse500Errors;

final class DownloadCsvResponse500 extends DTO
{
    public DownloadCsvResponse500Errors $errors;
}
