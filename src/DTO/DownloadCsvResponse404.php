<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DownloadCsvResponse404Errors;

final class DownloadCsvResponse404 extends DTO
{
    public DownloadCsvResponse404Errors $errors;
}
