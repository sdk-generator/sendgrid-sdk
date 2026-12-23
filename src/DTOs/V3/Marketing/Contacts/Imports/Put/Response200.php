<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Imports\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ImportContactResponse200UploadHeaders;

final class Response200 extends DTO
{
    public string $job_id;

    public ImportContactResponse200UploadHeaders $upload_headers;

    public string $upload_uri;
}
