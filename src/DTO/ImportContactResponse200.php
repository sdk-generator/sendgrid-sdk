<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ImportContactResponse200UploadHeaders;

final class ImportContactResponse200 extends DTO
{
    public string $job_id;

    public ImportContactResponse200UploadHeaders $upload_headers;

    public string $upload_uri;
}
